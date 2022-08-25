<?php

namespace Drupal\fotmob\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\fotmob\FotmobService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for fotmob routes.
 */
class FotmobController extends ControllerBase
{

    /**
     * The fotmob service.
     *
     * @var FotmobService
     */
    protected $fotmobService;

    /**
     * @param FotmobService $fotmobService
     */
    public function __construct(FotmobService $fotmobService)
    {
        $this->fotmobService = $fotmobService;
    }

    /**
     * {@inheritdoc}
     */
    public static function create(ContainerInterface $container)
    {
        return new static(
            $container->get('fotmob.service')
        );
    }

    /**
     * Builds the response.
     */
    public function build()
    {
        // Récupération de la date.
        $date = \Drupal::request()->get('date');
        $date = $date ?? date('Ymd');

        // Récupération des matchs du jour.
        $data = $this->fotmobService->getMatchesByDate($date);

        $leagues = $data['leagues'];

        $build['date'] = [
            '#type' => 'date',
            '#value' => date('Y-m-d',strtotime($date)),
        ];

        foreach ($leagues as $league) {
            $header = [
                $league['primaryId'] => $league['name'],
            ];
            foreach ($league['matches'] as $match) {
                $rows[] = [
                    sprintf('%s - %s', $match['home']['longName'], $match['away']['longName'])
                ];
            }
            $build[] = [
                '#type' => 'table',
                '#header' => $header ?? [],
                '#rows' => $rows ?? [],
            ];
        }

        $build['#attached']['library'][] = 'fotmob/fotmob';

        return $build;
    }

}
