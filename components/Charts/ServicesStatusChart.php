<?php

namespace app\components\charts;
use app\models\Workorder;
use yii\helpers\Url;

/**
 * Class used for display Activation status information
 *
 * @package RMS.components
 */
class ServicesStatusChart extends AbstractChart {

    /**
     * @var string
     */
    protected $chartType = 'donut';

    /**
     * @var string
     */
    public $chartTitle = 'Request By Services';

    /**
     * @var string
     */
    protected $chartClass = 'services-status';

    /**
     * @var string
     */
    protected $chartIcon = 'fa fa-battery-empty';

    /**
     * @var string
     */
    protected $chartName = 'ServicesStatusChart';
    protected $chartColor = ["#00B000", "#FFC000", "#FF0000"];
    const AHC = 1;
    const AC = 2;
    const MV = 3;



    public static $gridTitle=[self::AHC=>'AHC',self::AC=>'AC',self::MV=>'MV'];

    /*
      Get Activation status from group2 table
     */

    public function getStatus() {
        $servicesList=Workorder::getServicesStatus();
        $chartData=[];
        foreach ($servicesList as $sercviceName=>$serviceCount){
            $temp = [];
            $temp['label'] =$sercviceName;
            $temp['value'] = $serviceCount;
            //$temp['href'] = Url::toRoute(["/dashboardgrid/activation-status", 'status' => self::AHC]);
            $chartData[] = $temp;
        }



//        $temp = [];
//        $temp['label'] = self::$gridTitle[self::AC];
//        $temp['href'] = Url::toRoute(["/dashboardgrid/activation-status", 'status' => self::AC]);
//        $temp['value'] = 7;
//        $chartData[] = $temp;
//
//        $temp = [];
//        $temp['label'] = self::$gridTitle[self::MV];
//        $temp['href'] = Url::toRoute(["/dashboardgrid/activation-status", 'status' => self::MV]);
//        $temp['value'] = 5;
//        $chartData[] = $temp;
        return $chartData;
    }

}
