<?php

namespace app\components;

use app\models\AuthItemChild;
use dektrium\rbac\models\AuthItem;
use Yii;
use app\models\Menu;
use app\assets\AppAsset;
use app\modules\users\models\Profile;
use yii\authclient\widgets\AuthChoice;
use yii\helpers\ArrayHelper;

class MenuHelper
{

    public static function getMenu()
    {

        $result = static::getMenuRecrusive(0);
       // pr($result);
        return $result;
    }


 public static function getActionHelper($route)
    {
        // pr($route);
       
        $actionList = '';
        if($route =='auth/invoice'  || $route =='auth/proforma-invoice'  ){
            $actions = ['update','index','detailview','delete','payment','invoice','export-pdf'];
        }else{
            $actions = ['update','index','detailview','delete','view','payment','invoice','export-pdf'];
        }
      
      
        foreach ($actions as $list) {

            if (Yii::$app->user->can($route . '/' . $list)) {

                $actionList .= '{' . $list . '}';
            }

        }
        // pr($actionList);
        return $actionList;
    }

    public static function getActionVisibleHelper($route)
    {

//   pr($route);
        $visibleList = [];
        $visible = ['create','export-excel','export-pdf','export-full-excel'];
        foreach ($visible as $Vlist) {
            if (Yii::$app->user->can($route . '/' . $Vlist)) {
                $visibleList[$Vlist] = "show";

            } else {
                $visibleList[$Vlist] = "hide";
            }
        }

        return $visibleList;
    }


    public static function getMapRole()
    {

        $result = static::getMenuRecursiveMapRole(NULL);
        return $result;
    }

    private static function getMenuRecursiveMapRole($parent)
    {


        // pr($parent);
        $items = \app\models\Menu::find()
            ->where(['parent_id' => $parent])
            ->andWhere(['role_list_disp' => 1])
            //->where(['IN', 'id', $itemslist])
            ->orderBy(['position' => 'asc'])
            ->asArray()->all();
        $result = [];
// pr($items);
        foreach ($items as $item) {

            $result[] = [
                'label' => $item['name'],
                'url' => \Yii::$app->params['domain_url'] . "main/web/index.php?r=" . $item['url'],
                'icon' => $item['icon'],
                'item' => $item,
                'items' => static::getMenuRecursiveMapRole($item['id']),

            ];

        }


        return $result;
    }




  }
