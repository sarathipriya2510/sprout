<?php

namespace app\components\charts;

use app\models\Workorder;
use yii\helpers\Url;

/**
 * Class used for display Activation status information
 *
 * @package RMS.components
 */
class WorkorderDetails extends AbstractChart {

    /**
     * @var string
     */
    protected $chartType = 'donut';

    /**
     * @var string
     */
    public $chartTitle = 'Workorder Details';

    /**
     * @var string
     */
    protected $chartClass = 'workorder-details';

    /**
     * @var string
     */
    protected $chartIcon = 'fa fa-battery-empty';

    /**
     * @var string
     */
    protected $chartName = 'WorkorderDetails';
    protected $chartColor = ["#00B000", "#FFC000", "#FF0000","#1f77b4"];
    const REQUEST = 1;
    const EVALUTION = 2;
    const INSTRUCTION = 3;
    const COMPLETION = 4;
    const STATUS = 5;



   public static $ChartLabel=[self::REQUEST=>'Request',self::EVALUTION=>'Evalution',self::INSTRUCTION=>'Instruction',self::COMPLETION=>'Completion',self::STATUS=>'Progress'];

    public static $gridTitle=[self::REQUEST=>'Request',self::EVALUTION=>'Evalution',self::COMPLETION=>'Completion',self::INSTRUCTION=>'Instruction',self::STATUS=>'Status'];

    /*
      Get Activation status from group2 table
     */

    public function getStatus() {

      $workOrderStatus = Workorder::getWorkOrderStatus();

        $temp = [];
        $temp['label'] = self::$ChartLabel[self::REQUEST];
        $temp['value'] = $workOrderStatus['request_count'];
        $temp['href'] = Url::toRoute(["/work-order/chartrequest?type=request"]);
        $chartData[] = $temp;

        $temp = [];
        $temp['label'] = self::$ChartLabel[self::EVALUTION];
        $temp['href'] = Url::toRoute(["/work-order/chartunattended?type=evaluation"]);
        $temp['value'] = $workOrderStatus['evalution_count'];
        $chartData[] = $temp;
        
        $temp = [];
        $temp['label'] = self::$ChartLabel[self::INSTRUCTION];
        $temp['href'] = Url::toRoute(["/work-order/chartinstruction"]);
        $temp['value'] = $workOrderStatus['instruction_count'];
        $chartData[] = $temp;
        
        $temp = [];
        $temp['label'] = self::$ChartLabel[self::STATUS];
        $temp['href'] = Url::toRoute(["/work-order/chartprogress?type=progress"]);
        $temp['value'] = $workOrderStatus['status_count'];
        $chartData[] = $temp;
        
        
        return $chartData;
    }

}
