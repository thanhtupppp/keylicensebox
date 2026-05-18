<div class="content has-text-centered">
  <p>Copyright <?php echo date('Y'); ?> <a class="footer-link-inherit" href="https://www.licensebox.app" target="_blank" rel="noopener">CodeMonks</a>, All rights reserved.</p>
</div>
<script src="<?php echo base_url(); ?>assets/js/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/BulmaTagsInput/js/bulma-tagsinput.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/DataTables/js/datatables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/DataTables/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/dataTables.bulma.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/JQueryDateTimePicker/jquery.datetimepicker.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/JQueryValidation/jquery.validate.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/Select2/js/select2.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/Dropify/js/dropify.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/BulmaJS/js/bulma.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/ClipboardJS/clipboard.min.js"></script>
<script>
(function(window, $) {
  if (!$ || !$.fn || !$.fn.DataTable) {
    return;
  }

  var lbDataTableDefaults = {
    responsive: true,
    deferRender: true,
    autoWidth: false,
    pageLength: 25,
    lengthMenu: [[10, 25, 50, 100, 500], [10, 25, 50, 100, 500]],
    language: {
      processing: "<i class='fas fa-sync-alt fa-spin'></i> Loading. Please wait...",
      search: "",
      searchPlaceholder: "Search records..."
    }
  };

  window.lbWrapTableScroll = function(selector) {
    $(selector).each(function() {
      var $table = $(this);
      if (!$table.parent().hasClass('dataTables_scroll')) {
        $table.wrap('<div class="dataTables_scroll lb-data-table-shell" />');
      } else {
        $table.parent().addClass('lb-data-table-shell');
      }
    });
  };

  window.lbInitDataTable = function(selector, options) {
    var $table = $(selector);
    if (!$table.length) {
      return null;
    }

    var dataTable = $table.DataTable($.extend(true, {}, lbDataTableDefaults, options || {}));
    window.lbWrapTableScroll($table);
    return dataTable;
  };

  $(document).on('init.dt', function(e, settings) {
    var api = new $.fn.dataTable.Api(settings);
    var $wrapper = $(api.table().container());

    $wrapper.addClass('lb-data-table');
    $wrapper.find('.dataTables_filter input').attr({
      placeholder: 'Search records...',
      'aria-label': 'Search table records'
    });
  });

  $.fn.dataTable.ext.errMode = function(settings, techNote, message) {
    if (window.console && console.warn) {
      console.warn('DataTables warning:', message);
    }
  };
})(window, jQuery);
</script>
<?php if(($this->router->fetch_class()=='pages')&&($this->router->fetch_method()=='dashboard'||$this->router->fetch_method()=='view')): ?>
<script src="<?php echo base_url(); ?>assets/vendor/CanvasJS/canvasjs.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/Waypoints/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/CounterUp/jquery.counterup.min.js"></script>
<script src="<?php echo base_url(); ?>assets/vendor/SimpleBar/js/simplebar.min.js"></script>
<script>
jQuery(document).ready(function(){
	$(".counter").counterUp({
		delay: 30,
		time: 1000
	});
});
window.addEventListener('load', function (){
  CanvasJS.addColorSet("newColors",
    [
      "#8064A1",
      "#3CB371",  
      "#C0504E"         
    ]);
var chart = new CanvasJS.Chart("chartContainer", {
  colorSet: "newColors",
  animationEnabled: true,
  toolTip: {
    cornerRadius: 5,
    borderColor: "#209cee",
    fontColor: "#4a4a4a",
    borderThickness: 2
  },
  data: [{
    type: "pie",
    startAngle: -90,
    radius: 100,
    showInLegend: true,
    toolTipContent: "{name}: <strong>{y}</strong>",
    indexLabel: "{name}: {y}",
    dataPoints: [
      <?php $lic_res = $this->licenses_model->get_licenses_count_for_chart();
      if(!empty($lic_res['valid'])||!empty($lic_res['invalid'])||!empty($lic_res['blocked'])){ ?>
        { y: <?php echo $lic_res['valid']; ?>, name: "Valid" },
        { y: <?php echo $lic_res['invalid']; ?>, name: "Invalid" },
        { y: <?php echo $lic_res['blocked']; ?>, name: "Blocked" }
      <?php }
      ?>
    ]
  }]
});
showDefaultText(chart, "Not enough data for creating chart!");
setTimeout(function() {
       $("#chart-loading").fadeOut()
}, 0);
chart.render();
var chart = new CanvasJS.Chart("chartContainer2", {
  theme: "light2",
  animationEnabled: true,
  zoomEnabled: true,
  axisX: {
    valueFormatString: "DD MMM YYYY",
    lineThickness:0.7,
    tickThickness: 0.7,
  },
    axisY: {
    lineThickness:0.7,
    gridThickness: 0.7,
    tickThickness: 0.7,
    includeZero: false
  },
  toolTip: {
    shared: true,
    cornerRadius: 5,
    borderColor: "#209cee",
    fontColor: "#4a4a4a",
    borderThickness: 2
  },
  legend: {
    cursor: "pointer",
    verticalAlign: "bottom",
    horizontalAlign: "center",
    itemclick: toogleDataSeries
  },
      <?php 
      $chartdata='';
      $chartdata1='';
      $chartdata2='';
      $day='';
      $month='';
      $year='';
      $tday = ($day == "" ) ? "01" : $day;
      $tmonth = ($month == "" ) ? date("m") : $month;
      $tyear = ($year == "" ) ? date("Y") : $year;
     
      $month_sd = date("Y-m-d", strtotime($tmonth.'/'.$tday.'/'.$tyear));
      $month_ed = date("Y-m-d", strtotime('-1 second',strtotime('+1 month',strtotime($tmonth.'/'.$tday.'/'.$tyear))));
      $countf=0;
      while (strtotime($month_sd) <= strtotime($month_ed)) {
        $licenses_res = $this->licenses_model->get_licenses_based_on_date($month_sd,$month_sd." 23:59:59"); 
        $activations_res = $this->activations_model->get_activations_based_on_date($month_sd,$month_sd." 23:59:59"); 
        $updates_res = $this->downloads_model->get_update_downloads_based_on_date($month_sd,$month_sd." 23:59:59");

        $countf+=$licenses_res+$activations_res+$updates_res;

        $time = strtotime($month_sd);
        $dday=date('d', $time);
        $dmonth=(date('m', $time)-1);
        $dyear=date('Y', $time);

        $chartdata.="
        { x: new Date(".$dyear.",".$dmonth.",".$dday."), y: ".$licenses_res." },";
        $chartdata1.="
        { x: new Date(".$dyear.",".$dmonth.",".$dday."), y: ".$activations_res." },";
        $chartdata2.="
        { x: new Date(".$dyear.",".$dmonth.",".$dday."), y: ".$updates_res." },";
        $month_sd = date ("Y-m-d", strtotime("+1 day", strtotime($month_sd)));
      }
    ?>
  data: [{
    type:"line",
    axisYType: "primary",
    name: "License Added/Modified",
    showInLegend: true,
    dataPoints: [  
      <?php if(!empty($countf)){echo $chartdata;}  ?>
    ]
  },
  {
    type: "line",
    lineDashType: "shortDot",
    axisYType: "primary",
    name: "Valid Activations",
    showInLegend: true,
    color: "#A1BF63",
    dataPoints: [
     <?php if(!empty($countf)){echo $chartdata1;} ?>
    ]
  },
  {
    type: "line",
    lineDashType: "shortDashDot",
    axisYType: "primary",
    name: "Updates Downloaded",
    showInLegend: true,
    color: "#51CDA0",
    dataPoints: [
      <?php if(!empty($countf)){echo $chartdata2;} ?>
    ]
  }]
});
showDefaultText(chart, "Not enough data for creating chart!");
setTimeout(function() {
       $("#chart-loading2").fadeOut()
}, 0);
chart.render();
if(chart.axisY[0].get("interval") < 1){
      chart.axisY[0].set("interval", 1);  
}
function showDefaultText(chart, text){   
   var isEmpty = !(chart.options.data[0].dataPoints && chart.options.data[0].dataPoints.length > 0);
   if(!chart.options.subtitles)
    (chart.options.subtitles = []);
   
   if(isEmpty)
    chart.options.subtitles.push({
     text : text,
     fontFamily: "Calibri",
     fontWeight: "bold",
     fontSize: 14,
     verticalAlign : 'center',
   });
   else
    (chart.options.subtitles = []);
}
function toogleDataSeries(e){
  if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible) {
    e.dataSeries.visible = false;
  } else{
    e.dataSeries.visible = true;
  }
  chart.render();
}
});
</script>
<?php endif; ?>
<?php if(($this->router->fetch_class()=='licenses')&&($this->router->fetch_method()=='index')): ?>
<script src="<?php echo base_url(); ?>assets/vendor/Ckeditor/ckeditor.js"></script>
<script>
$(document).on('click', '.with-email-confirmation', function(){
    var CkToolbar = ['bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote', 'undo', 'redo'];
    var id = $(this).data("id");
    Bulma.create('alert', {
    type: 'link',
    title: 'Email license details to the client?',
    body: '<form id="send_email_form" method="post" accept-charset="utf-8" action="<?=base_url();?>licenses/email_license"><input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" /><input type="hidden" name="product" value="' + $(this).data("product") + '" /><div class="field"><label class="label">Client Email Address</label><div class="control"><input class="input" type="email" name="email" id="email" value="' + $(this).data("email") + '" placeholder="Enter client email address" required><p id="email_error" style="display:none!important" class="is-danger">This field is required.</p></div></div><div class="field"><label class="label">Email Subject</label><div class="control"><input class="input" type="text" name="subject" id="subject" value="' + $(this).data("product") + ' - License Information" placeholder="Enter email subject" required><p id="subject_error" style="display:none!important" class="is-danger">This field is required.</p></div></div><div class="field"><label class="label">Message</label><div class="control"><textarea class="textarea" name="email_license_details" id="email_license_details" placeholder="Enter email message" rows="6">Hello, <br><br> Your license information is: <br><br> ' + $(this).data("client") + ' License Code: <b>' + $(this).data("license") + '</b> <br> License Uses: <b>' + $(this).data("uses") + '</b> ' + $(this).data("expiration") + ' <br><br> Thank you for your purchase!</textarea><p id="message_error" style="display:none!important" class="is-danger">This field is required.</p></div></div></form>',
    confirm: {
        close: false,
        label: 'Send',
        classes: ['modal-button-small', 'modal-button-confirm'],
        onClick: function() {
          if(document.getElementById("email").value.length == 0){
            $('#email').addClass('is-danger');
            $('#email_error').show();
          }
          if(document.getElementById("subject").value.length == 0){
            $('#subject').addClass('is-danger');
            $('#subject_error').show();
          }
          if(document.getElementById("email_license_details").value.length == 0){
            $('#email_license_details').addClass('is-danger');
            $('#message_error').show();
          }
          if((document.getElementById("email").value.length != 0)&&(document.getElementById("subject").value.length != 0)&&(document.getElementById("email_license_details").value.length != 0)){
            $("#send_email_form").submit();
          }else{
            return false;
          }
        },
    },
    cancel: {
        label: 'Cancel',
        classes: ['modal-button-small', 'modal-button-cancel'],
        onClick: function() {
            return false;
        }
    }
  });
  ClassicEditor.create( document.querySelector( '#email_license_details' ), {
    toolbar: CkToolbar,
    link: {
      decorators: {
        addTargetToLinks: {
          mode: 'manual',
          label: 'Open in a new tab',
          attributes: {
            target: '_blank'
          }
        }
      }
    }
  });
});
</script>
<script>
$(document).ready(function(){
  var licenses_table = lbInitDataTable('#licenses_table', {
      "processing": true,
      "serverSide": true,
      "order": [[ 4, "desc" ]],
      "dom": 'l<"table_custom_buttons">ftipr',
      initComplete: function() {
        var $wrapper = $(this.api().table().container());
        $wrapper.find("div.table_custom_buttons").html('<button type="button" class="button is-small is-danger is-rounded" name="delete_selected_license" id="delete_selected_license">Delete Selected</button>');
      },
      "ajax":{
        "url": "<?php echo base_url('licenses/get_licenses') ?>",
        "dataType": "json",
        "type": "POST",
        "data":{  '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>' }
      },
      error: function(){ 
        $("#licenses_table").html("");
        $("#licenses_table_processing").hide();
      },
      "columnDefs": [
        { "orderable": false, "width": 150, "targets": [8] },
        { "orderable": false, "width": 20, "targets": [0] }
      ]

  });
  $('body').on('click', '#delete_license_select_all', function(){
    if(this.checked){
      $('.delete_license_checkbox').each(function(){
        this.checked = true;
        $(this).closest('tr').addClass('removeRow');
      });
    }else{
      $('.delete_license_checkbox').each(function(){
        this.checked = false;
        $(this).closest('tr').removeClass('removeRow');
      });
    }
  });
  $('body').on('click', '.delete_license_checkbox', function(){
    if($('.delete_license_checkbox:checked').length == $('.delete_license_checkbox').length){
        $('#delete_license_select_all').prop('checked', true);
    }else{
        $('#delete_license_select_all').prop('checked', false);
    }
    if($(this).is(':checked')){
     $(this).closest('tr').addClass('removeRow');
    }
    else{
     $(this).closest('tr').removeClass('removeRow');
    }
  });
  $('body').on('click', '#delete_selected_license', function(){
    var checkbox = $('.delete_license_checkbox:checked');
    if(checkbox.length > 0)
    {
      Bulma.create('alert', {
        type: 'danger',
        title: 'Are you sure to delete selected licenses?',
        body: 'Please note that all of the relevant records like (activation logs) for each license will also be permanently deleted.',
        confirm: {
          label: 'Confirm',
          classes: ['modal-button-small', 'modal-button-confirm'],
          onClick: function() {
          var checkbox_value = [];
          $(checkbox).each(function(){
            checkbox_value.push($(this).val());
          });
          $.ajax({
            url:"<?php echo base_url(); ?>licenses/delete_selected",
            method:"POST",
            data:{'<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>', 'delete_licenses_checkbox':checkbox_value},
            success:function(){
              $('.removeRow').fadeOut(1500);
              setTimeout( function(){ 
                licenses_table.ajax.reload();
                Bulma.create('notification', {
                  body: 'Selected licenses were successfully deleted.',
                  dismissInterval: 4000,
                  isDismissable: true,
                  color: 'success',
                  parent: document.getElementById('delete_notification')
                }).show();
              }, 1500);
            }
           });
          }
        },
        cancel: {
          label: 'Cancel',
          classes: ['modal-button-small', 'modal-button-cancel'],
          onClick: function() {
              return false;
          }
        }
      });
    }else{
      Bulma.create('notification', {
        body: 'Please select at least one license for bulk deleting.',
        dismissInterval: 4000,
        isDismissable: true,
        color: 'danger',
        parent: document.getElementById('delete_notification')
      }).show();
    }
  });
});
</script>
<?php endif; ?>
<?php if(($this->router->fetch_class()=='activations')&&($this->router->fetch_method()=='index')): ?>
<script>
$(document).ready(function () {
  var activations_table = lbInitDataTable('#activations_table', {
      "processing": true,
      "serverSide": true,
      "order": [[ 6, "desc" ]],
      "dom": 'l<"table_custom_buttons">ftipr',
      initComplete: function() {
        var $wrapper = $(this.api().table().container());
        $wrapper.find("div.table_custom_buttons").html('<button type="button" class="button is-small is-danger is-rounded" name="delete_selected_activation" id="delete_selected_activation">Delete Selected</button>');
      },
      "ajax":{
        "url": "<?php echo base_url('activations/get_activations') ?>",
        "dataType": "json",
        "type": "POST",
        "data":{  '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>' }
      },
      error: function(){ 
        $("#activations_table").html("");
        $("#activations_table_processing").hide();
      },
      "columnDefs": [
        { "orderable": false, "targets": [7] },
        { "orderable": false, "width": 20, "targets": [0] }
      ]
  });
  $('body').on('click', '#delete_activation_select_all', function(){
    if(this.checked){
      $('.delete_activation_checkbox').each(function(){
        this.checked = true;
        $(this).closest('tr').addClass('removeRow');
      });
    }else{
      $('.delete_activation_checkbox').each(function(){
        this.checked = false;
        $(this).closest('tr').removeClass('removeRow');
      });
    }
  });
  $('body').on('click', '.delete_activation_checkbox', function(){
    if($('.delete_activation_checkbox:checked').length == $('.delete_activation_checkbox').length){
        $('#delete_activation_select_all').prop('checked', true);
    }else{
        $('#delete_activation_select_all').prop('checked', false);
    }
    if($(this).is(':checked')){
     $(this).closest('tr').addClass('removeRow');
    }
    else{
     $(this).closest('tr').removeClass('removeRow');
    }
  });
  $('body').on('click', '#delete_selected_activation', function(){
    var checkbox = $('.delete_activation_checkbox:checked');
    if(checkbox.length > 0)
    {
      Bulma.create('alert', {
        type: 'danger',
        title: 'Are you sure to delete selected activations?',
        body: 'Please note that this action cannot be undone.',
        confirm: {
          label: 'Confirm',
          classes: ['modal-button-small', 'modal-button-confirm'],
          onClick: function() {
          var checkbox_value = [];
          $(checkbox).each(function(){
            checkbox_value.push($(this).val());
          });
          $.ajax({
            url:"<?php echo base_url(); ?>activations/delete_selected",
            method:"POST",
            data:{'<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>', 'delete_activations_checkbox':checkbox_value},
            success:function(){
              $('.removeRow').fadeOut(1500);
              setTimeout( function(){ 
                activations_table.ajax.reload();
                Bulma.create('notification', {
                  body: 'Selected activations were successfully deleted.',
                  dismissInterval: 4000,
                  isDismissable: true,
                  color: 'success',
                  parent: document.getElementById('delete_notification')
                }).show();
              }, 1500);
            }
           });
          }
        },
        cancel: {
          label: 'Cancel',
          classes: ['modal-button-small', 'modal-button-cancel'],
          onClick: function() {
              return false;
          }
        }
      });
    }else{
      Bulma.create('notification', {
        body: 'Please select at least one activation for bulk deleting.',
        dismissInterval: 4000,
        isDismissable: true,
        color: 'danger',
        parent: document.getElementById('delete_notification')
      }).show();
    }
  });
});
</script>
<?php endif; ?>
<?php if(($this->router->fetch_class()=='users')&&($this->router->fetch_method()=='activities')): ?>
<script>
$(document).ready(function(){
  var activities_table = lbInitDataTable('#activities_table', {
      "processing": true,
      "serverSide": true,
      "order": [[ 2, "desc" ]],
      "dom": 'l<"table_custom_buttons">ftipr',
      initComplete: function() {
        var $wrapper = $(this.api().table().container());
        $wrapper.find("div.table_custom_buttons").html('<button type="button" class="button is-small is-danger is-rounded" name="delete_selected_activity" id="delete_selected_activity">Delete Selected</button>');
      },
      "ajax":{
        "url": "<?php echo base_url('users/get_activities') ?>",
        "dataType": "json",
        "type": "POST",
        "data":{  '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>' }
      },
      "columnDefs": [
        { "orderable": true, "width": 190, "targets": [2] },
        { "orderable": false, "width": 50, "targets": [3] },
        { "orderable": false, "width": 20, "targets": [0] }
      ],
      error: function(){ 
        $("#activities_table").html("");
        $("#activities_table_processing").hide();
      }
  });
  $('body').on('click', '#delete_activity_select_all', function(){
    if(this.checked){
      $('.delete_activity_checkbox').each(function(){
        this.checked = true;
        $(this).closest('tr').addClass('removeRow');
      });
    }else{
      $('.delete_activity_checkbox').each(function(){
        this.checked = false;
        $(this).closest('tr').removeClass('removeRow');
      });
    }
  });
  $('body').on('click', '.delete_activity_checkbox', function(){
    if($('.delete_activity_checkbox:checked').length == $('.delete_activity_checkbox').length){
        $('#delete_activity_select_all').prop('checked', true);
    }else{
        $('#delete_activity_select_all').prop('checked', false);
    }
    if($(this).is(':checked')){
     $(this).closest('tr').addClass('removeRow');
    }
    else{
     $(this).closest('tr').removeClass('removeRow');
    }
  });
  $('body').on('click', '#delete_selected_activity', function(){
    var checkbox = $('.delete_activity_checkbox:checked');
    if(checkbox.length > 0)
    {
      Bulma.create('alert', {
        type: 'danger',
        title: 'Are you sure to delete selected activity logs?',
        body: 'Please note that this action cannot be undone.',
        confirm: {
          label: 'Confirm',
          classes: ['modal-button-small', 'modal-button-confirm'],
          onClick: function() {
          var checkbox_value = [];
          $(checkbox).each(function(){
            checkbox_value.push($(this).val());
          });
          $.ajax({
            url:"<?php echo base_url(); ?>users/delete_selected_activity",
            method:"POST",
            data:{'<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>', 'delete_activities_checkbox':checkbox_value},
            success:function(response){
              if (response && response.status === false) {
                Bulma.create('notification', {
                  body: (response.message || response.error || 'This feature is disabled in the demo version.'),
                  dismissInterval: 4000,
                  isDismissable: true,
                  color: 'danger',
                  parent: document.getElementById('delete_notification')
                }).show();
                return;
              }
              $('.removeRow').fadeOut(1500);
              setTimeout( function(){ 
                activities_table.ajax.reload();
                Bulma.create('notification', {
                  body: 'Selected activity logs were successfully deleted.',
                  dismissInterval: 4000,
                  isDismissable: true,
                  color: 'success',
                  parent: document.getElementById('delete_notification')
                }).show();
              }, 1500);
            },
            error:function(xhr){
              var responseMessage = 'This feature is disabled in the demo version.';
              if (xhr && xhr.responseJSON) {
                responseMessage = xhr.responseJSON.message || xhr.responseJSON.error || responseMessage;
              }
              Bulma.create('notification', {
                body: responseMessage,
                dismissInterval: 4000,
                isDismissable: true,
                color: 'danger',
                parent: document.getElementById('delete_notification')
              }).show();
            }
           });
          }
        },
        cancel: {
          label: 'Cancel',
          classes: ['modal-button-small', 'modal-button-cancel'],
          onClick: function() {
              return false;
          }
        }
      });
    }else{
      Bulma.create('notification', {
        body: 'Please select at least one activity log for bulk deleting.',
        dismissInterval: 4000,
        isDismissable: true,
        color: 'danger',
        parent: document.getElementById('delete_notification')
      }).show();
    }
  });
});
</script>
<?php endif; ?>
<?php if(($this->router->fetch_class()=='downloads')&&($this->router->fetch_method()=='index')): ?>
<script>
$(document).ready(function(){
  var downloads_table = lbInitDataTable('#downloads_table', {
      "processing": true,
      "serverSide": true,
      "order": [[ 5, "desc" ]],
      "dom": 'l<"table_custom_buttons">ftipr',
      initComplete: function() {
        var $wrapper = $(this.api().table().container());
        $wrapper.find("div.table_custom_buttons").html('<button type="button" class="button is-small is-danger is-rounded" name="delete_selected_download" id="delete_selected_download">Delete Selected</button>');
      },
      "ajax":{
        "url": "<?php echo base_url('downloads/get_update_downloads') ?>",
        "dataType": "json",
        "type": "POST",
        "data":{  '<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>' }
      },
      error: function(){ 
        $("#downloads_table").html("");
        $("#downloads_table_processing").hide();
      },
      "columnDefs": [
        { "orderable": false, "targets": [7] },
        { "orderable": false, "width": 20, "targets": [0] }
      ]
  });
  $('body').on('click', '#delete_download_select_all', function(){
    if(this.checked){
      $('.delete_download_checkbox').each(function(){
        this.checked = true;
        $(this).closest('tr').addClass('removeRow');
      });
    }else{
      $('.delete_download_checkbox').each(function(){
        this.checked = false;
        $(this).closest('tr').removeClass('removeRow');
      });
    }
  });
  $('body').on('click', '.delete_download_checkbox', function(){
    if($('.delete_download_checkbox:checked').length == $('.delete_download_checkbox').length){
        $('#delete_download_select_all').prop('checked', true);
    }else{
        $('#delete_download_select_all').prop('checked', false);
    }
    if($(this).is(':checked')){
     $(this).closest('tr').addClass('removeRow');
    }
    else{
     $(this).closest('tr').removeClass('removeRow');
    }
  });
  $('body').on('click', '#delete_selected_download', function(){
    var checkbox = $('.delete_download_checkbox:checked');
    if(checkbox.length > 0)
    {
      Bulma.create('alert', {
        type: 'danger',
        title: 'Are you sure to delete selected download logs?',
        body: 'Please note that this action cannot be undone.',
        confirm: {
          label: 'Confirm',
          classes: ['modal-button-small', 'modal-button-confirm'],
          onClick: function() {
          var checkbox_value = [];
          $(checkbox).each(function(){
            checkbox_value.push($(this).val());
          });
          $.ajax({
            url:"<?php echo base_url(); ?>update_downloads/delete_selected",
            method:"POST",
            data:{'<?php echo $this->security->get_csrf_token_name(); ?>' : '<?php echo $this->security->get_csrf_hash(); ?>', 'delete_downloads_checkbox':checkbox_value},
            success:function(){
              $('.removeRow').fadeOut(1500);
              setTimeout( function(){ 
                downloads_table.ajax.reload();
                Bulma.create('notification', {
                  body: 'Selected update download logs were successfully deleted.',
                  dismissInterval: 4000,
                  isDismissable: true,
                  color: 'success',
                  parent: document.getElementById('delete_notification')
                }).show();
              }, 1500);
            }
           });
          }
        },
        cancel: {
          label: 'Cancel',
          classes: ['modal-button-small', 'modal-button-cancel'],
          onClick: function() {
              return false;
          }
        }
      });
    }else{
      Bulma.create('notification', {
        body: 'Please select at least one update download log for bulk deleting.',
        dismissInterval: 4000,
        isDismissable: true,
        color: 'danger',
        parent: document.getElementById('delete_notification')
      }).show();
    }
  });
});
</script>
<?php endif; ?>
<script>
function initNavbarBurgers() {
  var $navbarBurgers = Array.prototype.slice.call(document.querySelectorAll('.navbar-burger'), 0);
  if ($navbarBurgers.length === 0) {
    return;
  }

  $navbarBurgers.forEach(function ($el) {
    if ($el.dataset.burgerBound === 'true') {
      return;
    }

    $el.dataset.burgerBound = 'true';
    $el.addEventListener('click', function () {
      var target = $el.dataset.target;
      var $target = document.getElementById(target);

      if (!$target) {
        return;
      }

      $el.classList.toggle('is-active');
      $target.classList.toggle('is-active');
      $el.setAttribute('aria-expanded', $el.classList.contains('is-active') ? 'true' : 'false');
    });
  });
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initNavbarBurgers);
} else {
  initNavbarBurgers();
}

if (typeof BulmaTagsInput !== 'undefined' && typeof BulmaTagsInput.attach === 'function') {
  var bulmaTagsInputInstances = BulmaTagsInput.attach();
  bulmaTagsInputInstances.forEach(function (bulmaTagsInputInstance) {
    if (!bulmaTagsInputInstance || !bulmaTagsInputInstance.input) {
      return;
    }

    bulmaTagsInputInstance.input.onblur = function () {
      bulmaTagsInputInstance.add(bulmaTagsInputInstance.input.value);
      bulmaTagsInputInstance.input.value = "";
    };
  });
}

var clip = typeof ClipboardJS !== 'undefined' ? new ClipboardJS('.copy_to_clipboard') : null;
$(document).on('click', '.notification > button.delete', function(){
  $(this).parent().addClass('is-hidden');
  return false;
});
$(document).ready( function(){
  $('.date-time-picker').datetimepicker({
    format:'Y-m-d H:i:s'
  });
  lbInitDataTable('.ts', {
    "order": [],
    "stateSave": true,
    "dom": 'lfrtip'
  });
  lbWrapTableScroll('.nots');
  $('.dropify').dropify();
});
</script>
<script>
$(document).on('click', '.with-delete-confirmation', function(){
    var id = $(this).data("id");
    Bulma.create('alert', {
    type: 'danger',
    title: 'Are you sure to delete this ' + $(this).data("title") + '?',
    body: $(this).data("body"),
    confirm: {
        label: 'Confirm',
        classes: ['modal-button-small', 'modal-button-confirm'],
        onClick: function() {
          $("#delete_form_"+id).submit();
        },
    },
    cancel: {
        label: 'Cancel',
        classes: ['modal-button-small', 'modal-button-cancel'],
        onClick: function() {
            return false;
        }
    }
  });
});
</script>
<script>
$(function(){                
  function mobile_expandable_menu(){
    var isTouch = $(window).width() <= 1023;
    var $navbarLinks = $('.navbar-link');

    $navbarLinks.off('click.mobileMenu');

    if (isTouch) {
      $navbarLinks.next('.navbar-dropdown').hide();
      $navbarLinks.on('click.mobileMenu', function(event) {
        var $dropdown = $(this).next('.navbar-dropdown');
        if (!$dropdown.length) {
          return;
        }

        event.preventDefault();
        $dropdown.slideToggle();
      });
    }else{
      $navbarLinks.next('.navbar-dropdown').css('display','');
    }
  }
  mobile_expandable_menu();
  $(window).on('resize', mobile_expandable_menu);
});
</script>
<script>
  $(document).ready(function() {
    $('.is-select2').select2({
      placeholder: "Select an option",
      width: '100%'
    });
    $(".show_loading").click(function (e) {
      $(".show_loading").addClass("is-loading");
    });
  });
</script>
<?php 
if(($this->router->fetch_class()=='users')&&($this->router->fetch_method()=='login')){
  echo generate_form_validation_js($this->router->fetch_method());
}
if(($this->router->fetch_class()=='users')&&($this->router->fetch_method()=='forgot_password')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='users')&&($this->router->fetch_method()=='reset_password')){
  echo generate_form_validation_js($this->router->fetch_method());
}
if(($this->router->fetch_class()=='products')&&($this->router->fetch_method()=='add')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='products')&&($this->router->fetch_method()=='edit')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='products')&&($this->router->fetch_method()=='add_version')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='products')&&($this->router->fetch_method()=='edit_version')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='licenses')&&($this->router->fetch_method()=='create')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='licenses')&&($this->router->fetch_method()=='edit')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='generate_helpers')&&($this->router->fetch_method()=='external_helper')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='generate_helpers')&&($this->router->fetch_method()=='internal_helper')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='settings')&&($this->router->fetch_method()=='general_settings')){
  echo generate_form_validation_js($this->router->fetch_method());
} 
if(($this->router->fetch_class()=='settings')&&($this->router->fetch_method()=='email_settings')){
  echo generate_form_validation_js('test_email');
} 
if(($this->router->fetch_class()=='settings')&&($this->router->fetch_method()=='email_settings')){
  echo generate_form_validation_js($this->router->fetch_method()); ?>
<script>
$(document).ready(function(){
  checkEmailMethod();
  $("#email_method").change(checkEmailMethod); 
  checkSmtpAuthentication();
  $("#smtp_requires_authentication").change(checkSmtpAuthentication); 
});
function checkEmailMethod(){
  if ($("#email_method").val() == 'smtp') {
    $('#smtp_settings').show();
  } else {
    $('#smtp_settings').hide();
  }
}
function checkSmtpAuthentication(){
  if ($("#smtp_requires_authentication").val() == '1') {
    $('#smtp_authentication').show();
  } else {
    $('#smtp_authentication').hide();
  }
}
</script>
<?php } 
if(($this->router->fetch_class()=='settings')&&($this->router->fetch_method()=='api_settings')){
  echo generate_form_validation_js($this->router->fetch_method()); 
  ?>
<script>
function load_endpoints(val){
if(val === "internal"){
  document.getElementById('endpoints').style.display = "block";
  document.getElementById('internal_api').style.display = "block";
  document.getElementById('external_api').style.display = "none";
  $('#external_api :input').attr('disabled', true);
  $('#internal_api :input').removeAttr('disabled');;
}
else if(val === "external"){
  document.getElementById('endpoints').style.display = "block";
  document.getElementById('external_api').style.display = "block";
  document.getElementById('internal_api').style.display = "none";
  $('#internal_api :input').attr('disabled', true);
  $('#external_api :input').removeAttr('disabled');
}
}
</script>
  <?php
}
if(($this->router->fetch_class()=='settings')&&($this->router->fetch_method()=='account_settings')){
  echo generate_form_validation_js($this->router->fetch_method());
?>
<script>
$(document).ready(function() {
  check2FA();
  $("#enable_2fa").change(check2FA);
});
function check2FA() {
  if ($("#enable_2fa").is(":checked")) {
    $('#2fa_content').show();
  } else {
    $('#2fa_content').hide();
  }
}
$('#account_settings_form').on('submit', function(event) {
  if ($("#enable_2fa").is(":checked")) {
    event.preventDefault();
    Bulma.create('alert', {
      type: 'danger',
      title: 'Confirm Two Factor Authentication (2FA)',
      body: 'If you lose access to your phone, you will need to reset 2FA through the database. Are you sure you want to proceed and enable 2FA?',
      confirm: {
        label: 'Confirm',
        classes: ['modal-button-small', 'modal-button-confirm'],
        onClick: function() {
          $('#account_settings_form').off('submit');
          $("#account_settings_form").submit();
        },
      },
      cancel: {
        label: 'Cancel',
        classes: ['modal-button-small', 'modal-button-cancel'],
        onClick: function() {
          $('#account_settings_form_submit').removeClass('is-loading');
        }
      }
    });
  } else {
    return true;
  }
});
</script>
<?php } 
if(($this->router->fetch_class()=='settings')&&($this->router->fetch_method()=='account_settings')){
  echo generate_form_validation_js('account_settings2');
} ?>
<script>
(function() {
  var toastClasses = ['is-success', 'is-danger', 'is-warning', 'is-primary', 'is-link', 'is-info'];
  var toastDurations = {
    'is-success': 4200,
    'is-info': 5000,
    'is-link': 5000,
    'is-primary': 5000,
    'is-warning': 6200,
    'is-danger': 7000
  };
  var maxVisibleToasts = 4;

  function getNotificationType(node) {
    for (var i = 0; i < toastClasses.length; i++) {
      if (node.classList.contains(toastClasses[i])) {
        return toastClasses[i];
      }
    }
    return 'is-link';
  }

  function getNotificationIcon(typeClass) {
    if (typeClass === 'is-success') { return 'fa-check-circle'; }
    if (typeClass === 'is-danger') { return 'fa-ban'; }
    if (typeClass === 'is-warning') { return 'fa-exclamation-triangle'; }
    if (typeClass === 'is-info') { return 'fa-info-circle'; }
    return 'fa-info-circle';
  }

  function ensureStack() {
    var stack = document.getElementById('lb-action-toast-stack');
    if (!stack) {
      stack = document.createElement('div');
      stack.id = 'lb-action-toast-stack';
      stack.className = 'lb-toast-stack';
      stack.setAttribute('role', 'status');
      stack.setAttribute('aria-live', 'polite');
      document.body.appendChild(stack);
    }
    return stack;
  }

  function removeToast(toast) {
    if (!toast || !toast.parentNode) {
      return;
    }
    toast.classList.remove('is-visible');
    setTimeout(function() {
      if (toast && toast.parentNode) {
        toast.parentNode.removeChild(toast);
      }
    }, 200);
  }

  function scheduleAutoClose(toast, typeClass) {
    var lifetime = toastDurations[typeClass] || 5000;
    var startedAt = Date.now();
    var remaining = lifetime;
    var timeoutId = null;

    function startTimer() {
      clearTimeout(timeoutId);
      timeoutId = setTimeout(function() {
        removeToast(toast);
      }, remaining);
    }

    function pauseTimer() {
      clearTimeout(timeoutId);
      remaining = Math.max(0, remaining - (Date.now() - startedAt));
    }

    function resumeTimer() {
      startedAt = Date.now();
      startTimer();
    }

    toast.addEventListener('mouseenter', pauseTimer);
    toast.addEventListener('mouseleave', resumeTimer);
    startTimer();
  }

  function enforceToastLimit(stack) {
    while (stack.children.length > maxVisibleToasts) {
      removeToast(stack.children[0]);
    }
  }

  function createToastFromNotification(node) {
    if (!node || !node.parentNode) {
      return;
    }
    if (node.dataset.lbToastified === '1') {
      return;
    }
    if (node.closest('.lb-toast-stack')) {
      return;
    }
    if (!node.querySelector('button.delete')) {
      return;
    }

    var cloned = node.cloneNode(true);
    var deleteBtn = cloned.querySelector('button.delete');
    if (deleteBtn) {
      deleteBtn.parentNode.removeChild(deleteBtn);
    }

    var content = (cloned.innerHTML || '').trim();
    if (!content) {
      return;
    }

    node.dataset.lbToastified = '1';

    var typeClass = getNotificationType(node);
    var stack = ensureStack();
    var toast = document.createElement('article');
    toast.className = 'notification lb-toast ' + typeClass;
    toast.innerHTML =
      '<button class="delete" aria-label="Dismiss"></button>' +
      '<div class="lb-toast-body">' +
      '<span class="lb-toast-icon"><i class="fas ' + getNotificationIcon(typeClass) + '"></i></span>' +
      '<div class="lb-toast-text">' + content + '</div>' +
      '</div>';

    stack.appendChild(toast);
    enforceToastLimit(stack);

    requestAnimationFrame(function() {
      toast.classList.add('is-visible');
    });

    toast.querySelector('.delete').addEventListener('click', function() {
      removeToast(toast);
    });

    scheduleAutoClose(toast, typeClass);
    node.parentNode.removeChild(node);
  }

  function mountActionToasts(root) {
    var host = root || document;
    var notifications = host.querySelectorAll('.notification');
    for (var i = 0; i < notifications.length; i++) {
      createToastFromNotification(notifications[i]);
    }
  }

  function watchFutureNotifications() {
    var observer = new MutationObserver(function(mutations) {
      for (var i = 0; i < mutations.length; i++) {
        var mutation = mutations[i];
        for (var j = 0; j < mutation.addedNodes.length; j++) {
          var added = mutation.addedNodes[j];
          if (!added || added.nodeType !== 1) {
            continue;
          }
          if (added.matches && added.matches('.notification')) {
            createToastFromNotification(added);
          } else if (added.querySelectorAll) {
            mountActionToasts(added);
          }
        }
      }
    });
    observer.observe(document.body, { childList: true, subtree: true });
  }

  document.addEventListener('DOMContentLoaded', function() {
    ensureStack();
    mountActionToasts(document);
    watchFutureNotifications();
  });
})();
</script>
<script>
$(document).ready(function(){
  $(".toggle-password").click(function() {
    $(this).text($(this).text() == 'show' ? 'hide' : 'show');
    var input = $($(this).attr("toggle"));
    if (input.attr("type") == "password") {
      input.attr("type", "text");
    } else {
      input.attr("type", "password");
    }
  });
});
</script>
</body>
</html>
