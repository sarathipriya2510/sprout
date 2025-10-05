<?php

namespace app\components\charts;

use app\models\MessageReceiveGroup2;
use app\models\Workorder;
use yii\helpers\Url;

/**
 * Class used for display Activation status information
 *
 * @package RMS.components
 */
class SparepartChart extends AbstractChart {

    /**
     * @var string
     */
    protected $chartType = 'donut';

    /**
     * @var string
     */
    public $chartTitle = 'Total Assets';

    /**
     * @var string
     */
    protected $chartClass = 'spare-status';

    /**
     * @var string
     */
    protected $chartIcon = 'fa fa-battery-empty';

    /**
     * @var string
     */
    protected $chartName = 'SparepartChart';
    protected $chartColor = ["#00B000", "#FFC000", "#FF0000"];
    const ASSETCOUNT = 1;
    const SPAREPARTSCOUNT = 2;
    const FAULTASSETCOUNT = 3;
    public static $gridTitle=[self::ASSETCOUNT=>'Total Asset',self::SPAREPARTSCOUNT=>'Total Spare Parts',self::FAULTASSETCOUNT=>'Fault Asset'];

    /*
      Get Activation status from group2 table
     */

    public function getStatus() {
        
        $AssetStatus = Workorder::getAssetStatus();

        $temp = [];
        $temp['label'] = self::$gridTitle[self::ASSETCOUNT];
        $temp['value'] = $AssetStatus['Total Asset'];
        $temp['href'] = Url::toRoute(["/asset-master/index"]);
        $chartData[] = $temp;

//        $temp = [];
//        $temp['label'] = self::$gridTitle[self::SPAREPARTSCOUNT];
//        //$temp['href'] = Url::toRoute(["/dashboardgrid/activation-status", 'status' => self::EVALUTION]);
//        $temp['value'] = $AssetStatus['Total Spare Parts'];
//        $chartData[] = $temp;
        
        $temp = [];
        $temp['label'] = self::$gridTitle[self::FAULTASSETCOUNT];
        $temp['value'] = $AssetStatus['Falut Asset'];
        $temp['href'] = Url::toRoute(["/work-order/chartasset"]);
        $chartData[] = $temp;


        return $chartData;
    }

}
