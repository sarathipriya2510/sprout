<?php

namespace app\components\charts;

use app\models\Workorder;
use yii\helpers\Url;

/**
 * Class used for display Activation status information
 *
 * @package RMS.components
 */
class PriorityChart extends AbstractChart {

    /**
     * @var string
     */
    protected $chartType = 'donut';

    /**
     * @var string
     */
    public $chartTitle = 'Priority Status';

    /**
     * @var string
     */
    protected $chartClass = 'priorty-status';

    /**
     * @var string
     */
    protected $chartIcon = 'fa fa-battery-empty';

    /**
     * @var string
     */
    protected $chartName = 'PriorityChart';
    protected $chartColor = ["#00B000", "#FFC000", "#FF0000"];
    const NORMAL = 1;
    const HIGH = 2;
    const CRITICAL = 3;



    public static $gridTitle=[self::NORMAL=>'Low',self::HIGH=>'High',self::CRITICAL=>'Critical'];

    /*
      Get Activation status from group2 table
     */

    public function getStatus() {

        $workOrderStatus=Workorder::getPriorityStatus();
        $temp = [];
        $temp['label'] = Workorder::$PRIORITY_STATUS[Workorder::PRIORITY_LOW];
        $temp['value'] = $workOrderStatus[Workorder::PRIORITY_LOW];
        $temp['href'] = Url::toRoute(["/work-order/chartrequest?type=low"]);
        $chartData[] = $temp;

        $temp = [];
        $temp['label'] = Workorder::$PRIORITY_STATUS[Workorder::PRIORITY_NORMAL];
        $temp['href'] = Url::toRoute(["/work-order/chartrequest?type=normal"]);
        $temp['value'] = $workOrderStatus[Workorder::PRIORITY_NORMAL];
        $chartData[] = $temp;

        $temp = [];
        $temp['label'] = Workorder::$PRIORITY_STATUS[Workorder::PRIORITY_CRITICAL];
        $temp['href'] = Url::toRoute(["/work-order/chartrequest?type=critical"]);
        $temp['value'] = $workOrderStatus[Workorder::PRIORITY_CRITICAL];
        $chartData[] = $temp;
        return $chartData;
    }

}
