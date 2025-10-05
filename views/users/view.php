<?php


use yii\helpers\Html;
use app\models\Quotation;
use yii\data\ActiveDataProvider;
use yii\helpers\ArrayHelper;
use yii\bootstrap\Modal;

$this->params['breadcrumbs'][] =['label'=>'Users List','url'=>['index']] ;
$userName = $model->username;
$this->params['breadcrumbs'][] = $userName;

Modal::begin([
        'header' => '<h4>Update User</h4>',
        'id' => 'updateemply',
        'size' => 'modal-lg',
    ]);

    echo "<div id ='modalemplyupdate'><div class='loader'></div></div>";
    Modal::end();
?>
<div class="content-wrapper">
    <section class="content-header">
        <h1>
        <i class="fa fa-eye" aria-hidden="true"></i> Views | <small> <?php echo  ucfirst($model['username']);?></small>        </h1>
        <ul class="breadcrumb">

</ul>    </section>
</div>
<div class="nav-tab-custom">
                    <ul class="nav nav-tabs">
                        <li class="active" id="summarytab"><a href="#summary" data-toggle="tab">User Details</a></li>
                
                    </ul>
                       <div class="tab-content">
        <div class="tab-pane summary active" id="summary">

            <div class="box-body table-responsive">
                <p class="text-right" >
                            <?=
                            Html::a(Yii::t('app', ' {modelClass}', [
                                        'modelClass' => 'Edit',
                                    ]), ['users/update', 'id' => $model->id], ['class' => 'btn btn-success', 'id' => 'modalEmplyUpdate']);
                            ?>  
              </p>       
<section class="content edusec-user-profile">
<div class="row">
    <div class="table-responsive">
	<table class="table">
		<colgroup>
			<col style="width:15%">
			<col style="width:35%">
			<col style="width:15%">
			<col style="width:35%">
		</colgroup>
		<tbody>
        <tr><th><h5>User Details</h5></th>
        </tr>
        <tr>
        <th>User Name</th>
			<td><?php echo  ucfirst($model['username']);?></td>
            
		</tr>
                <tr>
			<th>Role</th>
			<td><?php echo $model['role'];?></td>
			<th></th>
			<td></td>
		</tr>
    
	</tbody></table>
</div>
    </section>               
</div>
  </div>
         
      
    </div>
</div>


<?php
$this->registerJs("$(function() {
   $('#modalUpdate').click(function(e) {
     e.preventDefault();
     $('#update').modal('show').find('#modalupdate')
     .load($(this).attr('href'));
   });
   

});");
?>
<?php
$js = <<< JS
$(document).ready(function(){
    
   var url_parts = location.href.split('#');
        
        
    var last_segment = url_parts[url_parts.length-1];
    if(url_parts.length==2) {
        try {
            $('.nav-tabs #summarytab').removeClass('active');
            $('.tab-content #summary').removeClass('active');
            $('.tab-content #'+last_segment).addClass('active');
            $('.nav-tabs #'+last_segment+'tab').addClass('active');
         } catch (e) {
            $('.nav-tabs #summarytab').addClass('active');
         }   
    }
            
});
JS;
$this->registerJs($js);
?>

<?php
$this->registerJs("$(function() {
   $('#modalEmplyUpdate').click(function(e) {
     e.preventDefault();
     $('#updateemply').modal('show').find('#modalemplyupdate')
     .load($(this).attr('href'));
   });
});");
?>
<?php
$js = <<< JS
$(document).ready(function(){
    
   var url_parts = location.href.split('#');
        
        
    var last_segment = url_parts[url_parts.length-1];
    if(url_parts.length==2) {
        try {
            $('.nav-tabs #summarytab').removeClass('active');
            $('.tab-content #summary').removeClass('active');
            $('.tab-content #'+last_segment).addClass('active');
            $('.nav-tabs #'+last_segment+'tab').addClass('active');
         } catch (e) {
            $('.nav-tabs #summarytab').addClass('active');
         }   
    }
              
});
JS;
$this->registerJs($js);
?>    