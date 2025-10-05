<?php
namespace app\components\charts;
use app\models\Workorder;
use yii\helpers\Url;

/**
 * Class used for display Activation status information
 *
 * @package RMS.components
 */
class WorkorderStatusChart extends AbstractChart {

    /**
     * @var string
     */
    protected $chartType = 'donut';

    /**
     * @var string
     */
    public $chartTitle = 'Workorder Status';

    /**
     * @var string
     */
    protected $chartClass = 'activation-status';

    /**
     * @var string
     */
    protected $chartIcon = 'fa fa-battery-empty';

    /**
     * @var string
     */
    protected $chartName = 'WorkorderStatusChart';
    protected $chartColor = ["#FFC000","#FF0000","#00B000"];
    const REQUEST = 1;
    const EVALUTION = 2;
    const PROCESSING = 3;
    const COMPLETION = 4;
    const UNATTENDED = 5;

    public static $ChartLabel=[self::REQUEST=>'Request',self::EVALUTION=>'Evalution',self::PROCESSING=>'Processing',self::COMPLETION=>'Completion',self::UNATTENDED=>'Unattended'];

    public static $gridTitle=[self::REQUEST=>'Request',self::EVALUTION=>'Evalution',self::COMPLETION=>'Completion',self::PROCESSING=>'Processing',self::UNATTENDED=>'Unattended'];

    /*
      Get Activation status from group2 table
     */

    public function getStatus() {

        $workOrderStatus=Workorder::getWorkOrderStatus();

//        $temp = [];
//        $temp['label'] =self::$ChartLabel[self::REQUEST];
//        $temp['value'] = $workOrderStatus['request_count'];
//        //$temp['href'] = Url::toRoute(["/dashboardgrid/activation-status", 'status' => self::REQUEST]);
//        $chartData[] = $temp;
//
//        $temp = [];
//        $temp['label'] = self::$ChartLabel[self::EVALUTION];
//        //$temp['href'] = Url::toRoute(["/dashboardgrid/activation-status", 'status' => self::EVALUTION]);
//        $temp['value'] = $workOrderStatus['evalution_count'];
//        $chartData[] = $temp;

        $temp = [];
        $temp['label'] = self::$ChartLabel[self::UNATTENDED];
        $temp['href'] = Url::toRoute(["/work-order/chartunattended?type=unattended"]);
        $temp['value'] = $workOrderStatus['unattended_count'];
        $chartData[] = $temp;
        $temp = [];
        $temp['label'] = self::$ChartLabel[self::PROCESSING];
        $temp['href'] = Url::toRoute(["/work-order/chartprogress?type=processing"]);
        $temp['value'] = $workOrderStatus['progress_count'];
        $chartData[] = $temp;
        $temp = [];
        $temp['label'] = self::$ChartLabel[self::COMPLETION];
        $temp['href'] = Url::toRoute(["/work-order/chartstatus?type=completion"]);
        $temp['value'] = $workOrderStatus['completion_count'];
        $chartData[] = $temp;

        //pr($workOrderStatus);


        return $chartData;
    }

}
