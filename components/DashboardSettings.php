<?php

namespace app\components;

class DashboardSettings
{

    const PRIORITYCHART = 'PriorityChart';
    //const SERVICESSTATUSCHART = 'ServicesStatusChart';
    const WORKORDERSTATUS = 'WorkorderStatusChart';
    const SMSUTILIZATIONCHART = 'SmsUtilizationChart';
    const SPAREPARTPARTSCHART = 'SparepartChart';
    const COMMUNICATIONSTATUSCHART = 'CommunicationStatusChart';
    const PVSTATUSCHART = 'PVStatusChart';
    const FAULTSTATUSCHART = 'FaultStatusChart';
    const WORKORDERDETAILS = 'WorkorderDetails';

    const donutCHART = 'donut';
    const KNOBCHART = 'knob';
    const BARCHART = 'bar';
    const LOWTOHIGH = 'lowtohigh';
    const HIGHTOLOW = 'hightolow';

    public static $chartTypes = [
        self::WORKORDERDETAILS => self::donutCHART,
        self::WORKORDERSTATUS => self::donutCHART,
        self::PRIORITYCHART => self::donutCHART,
        //self::SERVICESSTATUSCHART => self::donutCHART,
        self::SPAREPARTPARTSCHART => self::donutCHART,
        
//        self::SMSUTILIZATIONCHART => self::KNOBCHART,
//        self::COMMUNICATIONSTATUSCHART => self::KNOBCHART,
//        self::PVSTATUSCHART => self::KNOBCHART,
//        self::FAULTSTATUSCHART => self::KNOBCHART,
    ];

//    public static $knobChartGroupColorSettings = [
//        self::SMSUTILIZATIONCHART => self::LOWTOHIGH,
//        self::COMMUNICATIONSTATUSCHART => self::LOWTOHIGH,
//        self::PVSTATUSCHART => self::HIGHTOLOW,
//        self::FAULTSTATUSCHART => self::HIGHTOLOW,
//
//    ];


    public static function getCharts($className)
    {
        $chartTypes = array_keys(self::$chartTypes);
        if (in_array($className, $chartTypes)) {
            $className = __namespace__ . '\\Charts\\' . $className;
            $class = new $className();
            return $class;
        } else {
            return null;
        }
    }

    public static function getAllChartSettingsByChartType($type)
    {
        $chartTypesList = self::$chartTypes;
        $chartSettings = [];
        foreach ($chartTypesList as $chartTitle => $chartType) {
            if ($type == $chartType) {
                $chartClass = self::getCharts($chartTitle);
                $chartSettings[$chartTitle] = $chartClass->getSettings();
            }
        }
        return $chartSettings;
    }

    public function getAllChartSettings()
    {
        $chartTypesList = self::$chartTypes;
        $chartSettings = [];
        foreach ($chartTypesList as $chartTitle => $chartType) {
            $chartClass = self::getCharts($chartTitle);
            $chartSettings[$chartTitle] = $chartClass->getSettings();
        }
        return $chartSettings;
    }

    public function getChartDataSettings($chartName)
    {
        $chartClass = self::getCharts($chartName);
        return $chartClass;
    }

}
