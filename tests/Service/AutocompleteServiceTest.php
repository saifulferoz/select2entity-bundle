<?php
namespace Tetranz\Select2EntityBundle\Tests\Service;

use PHPUnit\Framework\TestCase;
use Tetranz\Select2EntityBundle\Service\AutocompleteService;
use Symfony\Component\Form\FormFactoryInterface;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\HttpFoundation\Request;

class AutocompleteServiceTest extends TestCase
{
    public function testGetAutocompleteResultsReturnsArray()
    {
        $formFactory = $this->createMock(FormFactoryInterface::class);
        $doctrine = $this->createMock(ManagerRegistry::class);
        $service = new AutocompleteService($formFactory, $doctrine);
        $request = new Request(['field_name' => 'test', 'q' => 'a', 'page' => 1]);

        // Mock the form returned by the factory
        $form = $this->createMock(\Symfony\Component\Form\FormInterface::class);
        $config = $this->createMock(\Symfony\Component\Form\FormConfigInterface::class);
        $config->method('getOptions')->willReturn([
            'class' => 'App\\Entity\\Dummy',
            'property' => 'name',
            'primary_key' => 'id',
            'page_limit' => 10,
            'callback' => null,
        ]);
        $form->method('getConfig')->willReturn($config);
        $form->method('get')->with('test')->willReturn($form);
        $formFactory->method('create')->willReturn($form);

        // Mock repository to return empty results
        $repo = $this->createMock(\Doctrine\ORM\EntityRepository::class);
        $qb = $this->createMock(\Doctrine\ORM\QueryBuilder::class);
        $qb->method('select')->willReturnSelf();
        $qb->method('from')->willReturnSelf();
        $qb->method('where')->willReturnSelf();
        $qb->method('setParameter')->willReturnSelf();
        $query = $this->createMock(\Doctrine\ORM\Query::class);
        $query->method('getSingleScalarResult')->willReturn(0);
        $query->method('getResult')->willReturn([]);
        $qb->method('getQuery')->willReturn($query);
        $repo->method('createQueryBuilder')->willReturn($qb);
        $doctrine->method('getRepository')->willReturn($repo);

        $result = $service->getAutocompleteResults($request, 'dummy_type');
        $this->assertIsArray($result);
    }
}
