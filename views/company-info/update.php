<?php
use yii\widgets\ActiveForm;
use yii\helpers\Html;
use yii\web\View;
use kartik\file\FileInput;

$this->title = 'School Information';
$this->params['breadcrumbs'][] = $this->title;
$this->params['title_icon'] = 'fa-user';

$gstDisplay = [1=>'Yes',0=>'No'];
$homeUrl =Yii::$app->params['domain_url'];
$needPettycashTransaction=Yii::$app->params['needPettycashTransaction'];
?>


<style>
fieldset.scheduler-border {
    border: 1px solid #DBDEE0 !important;
    padding: 1.4em 1.4em 1.4em !important;
    margin: 0 0 1.5em 0 !important;
    -webkit-box-shadow: 0px 0px 0px 0px #000;
    box-shadow: 0px 0px 0px 0px #000;
}
legend.scheduler-border {
    font-size: 1.1em !important;
    font-weight: bold !important;
    text-align: left !important;
    width: auto;
    color: #428BCA;
    padding: 5px 15px;
    border: 1px solid #DBDEE0 !important;
    margin: 0;
}
</style>
<div id='msg' class='msg'></div>
<div class="customer-form form-vertical">
    <?php $form = ActiveForm::begin(['id'=>'active-form', 'action' => ['company-info/update'],'options' => ['enctype' => 'multipart/form-data','autocomplete' => 'off']]); 
    
 
    ?>
    
    
 

<div class="row">
<fieldset class="scheduler-border">
<legend class="scheduler-border">Site Configuration</legend>

<div class="row"> 
<div class="col-md-4">
            <?=
            $form->field($model, 'company_name', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
               // 'inputOptions' => ['class' => 'col-md-12 col-xs-12 text-line'],
              ])->textInput(['enableClientValidation' => false])->label('School Name')
            ?>
        </div>
        <div class="col-md-4">
            <?=
            $form->field($model, 'school_quote', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
               // 'inputOptions' => ['class' => 'col-md-12 col-xs-12 text-line'],
              ])->textInput(['enableClientValidation' => false])->label('School Quote')
            ?>
        </div>
        <div class="col-md-4">
            <?=
            $form->field($model, 'school_register_no', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
               // 'inputOptions' => ['class' => 'col-md-12 col-xs-12 text-line'],
              ])->textInput(['enableClientValidation' => false])->label('School Register No')
            ?>
        </div>
</div>

<div class="row"> 
<div class="col-md-4">
            <?=
            $form->field($model, 'email', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
              ])->textInput(['enableClientValidation' => false])->label('Email')
            ?>
        </div>
<div class="col-md-4">
            <?=
            $form->field($model, 'contact_number', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
              ])->textInput()->label('Phone Number')
            ?>
        </div>
        <div class="col-md-4">
            <?=
            $form->field($model, 'street', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
              ])->textInput()->label('Street')
            ?>
        </div>

      
</div>        
<div class="row"> 
    
<div class="col-md-4">
            <?=
            $form->field($model, 'city', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
            ])->textInput()->label('City')
            ?>
        </div>
<div class="col-md-4">
            <?=
            $form->field($model, 'state', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
               ])->textInput()->label('State')
            ?>
        </div>
        <div class="col-md-4">
            <?=
            $form->field($model, 'pincode', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
                    //'inputOptions' => ['class' => 'col-md-12 col-xs-12 text-line'],
            ])->textInput(['placeholder' => "Pincode"])->label('Pincode')
            ?>
        </div>
        
</div>        
<div class="row"> 
<div class="col-md-4">
            <?=
            $form->field($model, 'website', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
            ])->textInput(['placeholder' => "Website"])->label('Website')
            ?>
        </div>

<div class="col-md-4">
     <?=
            $form->field($model, 'gst_no', [
                'template' => "{label}\n
      <div class='col-md-12 col-xs-12'>
            {input}\n
            {hint}\n
            {error}
      </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
                    // 'inputOptions' => ['class' => 'col-md-12 col-xs-12 text-line'],
            ])->textInput(['placeholder' => " "])->label(' GSTIN')
            ?>    
        </div>
        <div class="col-md-2">  
            <label style="color:black">School Started Date</label>   
        <input id="basicFlatpickr1" name="CompanyInfo[incorporation_date]" class="form-control flatpickr flatpickr-input active" type="text" value="<?php echo date('d-m-Y', strtotime($model['incorporation_date'])); ?>" placeholder="Select Date..">
        <span class='glyphicon glyphicon-calendar form-control-feedback'></span>
    </div>

                        </div>
                        <div class="row">
                        <div class="col-md-4">
        <?php $model->isNewRecord ? $model->need_pettycash_transaction = 'Yes' : $model->need_pettycash_transaction = $model->need_pettycash_transaction ;  ?>
        <?=
                $form->field($model, 'need_pettycash_transaction', [
                    'template' => "{label}\n
          <div class='col-md-12 col-xs-12'>
                {input}\n
                {hint}\n
                {error}
          </div>",
                    'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
                ])->radioList($needPettycashTransaction,[
                   // 'prompt' => '  Select Gender',
                    'class'=>' login select from control',
                    //'name'=>'gst',
                ])->label("Need Pettycash Transaction?")
                ?>
     </div> 
        <div class="col-md-8">  
      <?php $invoicepath=\Yii::$app->params['domain_url'].'web/lib/img/system/'.$model->company_logo;  ?>

      <img src="<?php echo $invoicepath;?>" width="100" height="100">
        <?= 
        $form->field($model, 'company_logo', [
          'template' => "{label}\n
          <div class='col-md-4 '>
                {input}\n
                     
                
                {hint}\n
                {error}</div>",
          'labelOptions' => [ 'class' => 'col-md-12 control-label' ],
          'inputOptions' => [ 'class' => 'file','id'=>'invoice_logo','data-show-upload' => "false",'data-show-preview'=>"false" ]
        ])->fileInput()->label('Logo') ?>
   
</div>

</div>


   </fieldset>

</div>


       

        
        <div class="row">      
    <fieldset class="scheduler-border">
    <legend class="scheduler-border">Prefix</legend>
        <div class="row">     
            
        <div class="col-md-2">
            <?=
            $form->field($model, 'admission_prefix', [
                'template' => "{label}\n
                    <div class='col-md-12 col-xs-12'>
                    {input}\n
                    {hint}\n
                    {error}
                    </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
            ])->textInput()->label('Admission No')
            ?>
            </div> 
            <div class="col-md-2">
            <?=
            $form->field($model, 'rollno_prefix', [
                'template' => "{label}\n
                    <div class='col-md-12 col-xs-12'>
                    {input}\n
                    {hint}\n
                    {error}
                    </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
            ])->textInput()->label('Roll No')
            ?>
            </div>

            <div class="col-md-2">
            <?=
            $form->field($model, 'invoice_payment_prefix', [
                'template' => "{label}\n
                    <div class='col-md-12 col-xs-12'>
                    {input}\n
                    {hint}\n
                    {error}
                    </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
            ])->textInput()->label('Payment Receipt')
            ?>
            </div>

            <div class="col-md-2">
            <?=
            $form->field($model, 'employee_prefix', [
                'template' => "{label}\n
                    <div class='col-md-12 col-xs-12'>
                    {input}\n
                    {hint}\n
                    {error}
                    </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
            ])->textInput()->label('Employee')
            ?>
            </div>
            <div class="col-md-2">
            <?=
            $form->field($model, 'material_purchase_prefix', [
                'template' => "{label}\n
                    <div class='col-md-12 col-xs-12'>
                    {input}\n
                    {hint}\n
                    {error}
                    </div>",
                'labelOptions' => ['class' => 'col-md-12 col-xs-12 control-label', 'style' => 'color:black'],
            ])->textInput()->label('Material Purchase')
            ?>
            </div>
            </fieldset>
            </div>
      
   
   <div class="col-md-12" input-group-btn style="margin-top:21px">
        <div class="form-group">
            <label class="col-md-3 col-xs-12 control-label" for=""></label>
            <div class="col-md-12 col-xs-6">
            <?= Html::submitButton($model->isNewRecord ? 'Update' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success pull-right' : 'btn btn-primary pull-right']) ?> 
            </div>
        </div>
         </div>
<?php ActiveForm::end(); ?>  
    </div>
    <?= $this->registerJs("
    
       $('#basicFlatpickr1').datepicker({
      format: 'dd-mm-yyyy'
    });

      $('#companyinfo-academic_start_year').datetimepicker({
      
        format: 'DD-MM-YYYY',
      });

      $('#companyinfo-academic_end_year').datetimepicker({
      
        format: 'DD-MM-YYYY',
      });

", View::POS_READY); ?>

    <?= $this->registerJs("
    $('form#active-form').submit(function(e) {
        e.preventDefault();
        e.stopPropagation();
    
        $('#companyinfo-gst_no').removeClass('error-highlight');
     
       var formData = new FormData(this);

        $.ajax({
            url: $('#active-form').attr('action'),
            type: 'POST',
            data: formData,
            success: function(){
                          $('#msg').html('Company information updated');
                          $('#msg').show();
                          setTimeout(function() { $('#msg').fadeOut('slow'); }, 4000);
                          document.getElementById('active-form').reset();
    
                },
            cache: false,
            contentType: false,
            processData: false
        });
         
    });
    
", View::POS_READY); ?>

    