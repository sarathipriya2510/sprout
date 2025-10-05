<?php

$this->title = 'Groups';
$this->params['breadcrumbs'][] = $this->title;
$this->params['title_icon'] = 'fa';
?>
<div class="group-master-index">

    <div class="row">
        <div class="col-md-12 text-right add-label">

            <i class="fa <?= $this->params["title_icon"] ?>" aria-hidden="true"></i>
            <strong><?= $this->title; ?></strong>
            </a>
        </div>
    </div>
    <?php

    echo \yii2mod\c3\chart\Chart::widget([
        'options' => [
            'id' => 'popularity_chart'
        ],
        'clientOptions' => [
            'data' => [

                'columns' => [
                    ['4clk', -30, 10, 100, 400, 150, 250, 50, 100, 250],
                    ['7clk', 30, -20, 100, 400, 50, 250, 50, 120, 250],
                   
                ],
                'colors' => [
                    'Popularity' => '#4EB269',
                ],
                'type' => 'bar',
//                'types' => [
//                    'impressions' => 'spline',
//                    'reach' => 'bar',
//                ],
                'interaction'=>['enabled'=>false],
                'groups'=> [
                                ['4clk', '7clk']
                            ],

            ],
            'axis' => [
                'rotated'=> true,
                'x' => [
                    'type' => 'category',
                    'categories' => ['week1', 'week2', 'week3', 'week4', 'week5', 'week6', 'week7', 'week8', 'week9']
                ],
                
                'y' => [
                    'label' => [
                        'text' => 'Popularity',
                        'position' => 'outer-top'
                    ],
                    'min' => -50,
                    'max' => 300,
                    'padding' => ['top' => 10, 'bottom' => 0]
                ],

                'y2' => [
                    'show'=> false,
                    'label' => [
                        'text' => 'people',
                        'position' => 'outer-middle'
                    ],
                    'min' => 0,
                    'max' => 300,
                    'padding' => ['top' => 10, 'bottom' => 0]
                ],
                'y1' => [
                    'show'=> true,
                    'label' => [
                        'text' => 'energy',
                        'position' => 'outer-middle'
                    ],
                    'min' => 0,
                    'max' => 300,
                    'padding' => ['top' => 10, 'bottom' => 0]
                ],
            ],
            'interaction'=>['enabled'=>false],
//            'subchart' => [
//                'show' => true,
//                'size' => ['height' => 20],
//            ],
            'zoom' => [
                'enabled' => true,
                'rescale' => true],
            'extent' => [1, 10],


        ]
    ]);
    echo \yii2mod\c3\chart\Chart::widget([
        'options' => [
            'id' => 'user_chart'
        ],
        'clientOptions' => [
            'data' => [

                'columns' => [
                    ['reach', 30, 10, 100, 400, 150, 250, 50, 100, 250],
                    ['spend', 30, 20, 100, 400, 50, 250, 50, 120, 250],
                    ['impressions', 130, 20, 100, 400, 50, 250, 50, 120, 250],
                    ['cv', 40, 20, 100, 10, 50, 20, 50, 120, 250],


                ],
                'colors' => [
                    'Popularity' => '#4EB269',
                ],
                'type' => 'line',
                'types' => [
                    'impressions' => 'spline',

                    'reach' => 'bar',
                ],
            ],
            'axis' => [
                'x' => [
                    'type' => 'category',
                    'categories' => ['week1', 'week2', 'week3', 'week4', 'week5', 'week6', 'week7', 'week8', 'week9']
                ],
                'y' => [
                    'label' => [
                        'text' => 'Popularity',
                        'position' => 'outer-top'
                    ],
                    'min' => 0,
                    'max' => 100,
                    'padding' => ['top' => 10, 'bottom' => 0]
                ]
            ],
            'subchart' => [
                'size' => ['height' => 20],
            ]
        ]
    ]); ?>
</div>
</div>
