<?php

namespace Drupal\fotmob_data\Controller;

use Drupal\Core\Controller\ControllerBase;
use Drupal\fotmob_data\FotmobService;
use Symfony\Component\DependencyInjection\ContainerInterface;

/**
 * Returns responses for fotmob_data routes.
 */
class FotmobController extends ControllerBase
{

    /**
     * The fotmob_data service.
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
            $container->get('fotmob_data.service')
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

        // Champ date exposée.
        $build['#date'] = [
            '#type' => 'date',
            '#name' => 'date',
            '#value' => date('Y-m-d', strtotime($date)),
        ];

        // Construction tableau par league.
        foreach ($leagues as &$league) {
            $header = [];
            foreach ($league['matches'] as $match) {
                $rows[] = [
                    sprintf('%s - %s', $match['home']['longName'], $match['away']['longName'])
                ];
            }
            $league['table'] = [
                '#type' => 'table',
                '#header' => $header ?? [],
                '#rows' => $rows ?? [],
            ];
        }

        $build['#theme'] = 'fotmob_home';
        $build['#leagues'] = $leagues ?? [];

        $build['#attached']['library'][] = 'fotmob_data/fotmob_data';

        return $build;
    }

}
