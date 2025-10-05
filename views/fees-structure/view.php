<?php


use yii\helpers\Html;
use app\models\Transaction;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] =['label'=>'Fees Structure','url'=>['index']] ;
$this->params['breadcrumbs'][] =\app\components\Helper::getAcademicYearInfo($currentAcademicYear);

?>
<link href='<?php echo $domainUrl ?>/lib/css/customreport.css' rel="stylesheet">

<?php
$exporturl = $domainUrl.'fees-structure/fees-structure-export'.'?academicYear='.$_GET['academicYear'];
?>

<div class="container">
    <h2>
<i class="fa fa-id-card-o" aria-hidden="true"></i> Academic Year (<?php echo \app\components\Helper::getAcademicYearInfo($currentAcademicYear);?>) - Fees Structure List :  </h2>
<a class="btn btn-info pull-right submit" id="download" type="button" href="<?php echo $exporturl ?>">Download</a>
<div class="row">
  <table width="100%" style="white-space: nowrap;">
    <tr class="tblhead">
      <th>GRADE</th>
      <th>ADMISSION FEES</th>
      <th>MATERIAL FEES</th>
      <th>TERM I FEES</th>
      <th>TERM II FEES</th>
      <th>TERM III FEES</th>
    </tr>
    <?php
    foreach ($feesStructureContainer as $key => $feesStructureData) {
      // pr($feesStructureData);
    ?>
    <tr>
      <td>
            <?php echo $key; ?>
          </td>
          <td>
            <?php echo isset($feesStructureData[1])?$feesStructureData[1]:''; ?>
          </td>
          <td>
            <?php echo isset($feesStructureData[2])?$feesStructureData[2]:''; ?>
          </td>
          <td>
            <?php echo isset($feesStructureData[3])?$feesStructureData[3]:''; ?>
          </td>
          <td>
            <?php echo isset($feesStructureData[4])?$feesStructureData[4]:''; ?>
          </td>
          <td>
            <?php echo isset($feesStructureData[5])?$feesStructureData[5]:''; ?>
          </td>
    </tr>
    <?php } ?>
  </table>
</div>
</div>



