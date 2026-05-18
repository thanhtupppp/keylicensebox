<div class="container is-fluid main_body">  
<div class="section">
<?php if($this->session->flashdata('demo_status')): ?>
  <?php $flash = $this->session->flashdata('demo_status'); ?>
  <div class="notification is-<?php echo $flash['type']; ?>"><button class="delete"></button><?php echo $flash['message']; ?></div>
<?php endif; ?>
<div class="columns is-multiline dashboard-stat-grid">
    <div class="column">
      <div class="widget-stat widget-card has-shadow2 grow">
        <a href="<?php echo base_url(); ?>products">
          <div class="widget-card-body p-md">
            <div class="widget-media">
              <span class="m-r-md widget-background has-text-link">
                <i class="fas fa-database"></i>
              </span>
              <div class="media-body">
                <h3 class="m-b-none has-text-black"><span class="m-l-none counter"><?php echo thousands_currency_format($product_count, true)[0]; ?></span><?php echo thousands_currency_format($product_count, true)[1]; ?></h3>
                <p class="m-b-none has-text-grey-dark is-size-5-mobile is-size-6-5-tablet is-size-5-desktop shrink-text">Product<?php echo return_s($product_count); ?></p>
                <span class="has-text-grey-dark is-size-6">(<span class="counter"><?php echo thousands_currency_format($product_count_active, true)[0]; ?></span><?php echo thousands_currency_format($product_count_active, true)[1]; ?> active)</span>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div class="column">
      <div class="widget-stat widget-card has-shadow2 grow">
        <a href="<?php echo base_url(); ?>licenses">
          <div class="widget-card-body p-md">
            <div class="widget-media">
              <span class="m-r-md widget-background has-text-link">
                <i class="fas fa-key"></i>
              </span>
              <div class="media-body">
                <h3 class="m-b-none has-text-black"><span class="m-l-none counter"><?php echo thousands_currency_format($license_count, true)[0]; ?></span><?php echo thousands_currency_format($license_count, true)[1]; ?></h3>
                <p class="m-b-none has-text-grey-dark is-size-5-mobile is-size-6-5-tablet is-size-5-desktop shrink-text">License<?php echo return_s($license_count); ?></p>
                <span class="has-text-grey-dark is-size-6">(<span class="counter"><?php echo thousands_currency_format($license_count_active, true)[0]; ?></span><?php echo thousands_currency_format($license_count_active, true)[1]; ?> active)</span>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div class="column">
      <div class="widget-stat widget-card has-shadow2 grow">
        <a href="<?php echo base_url(); ?>activations">
          <div class="widget-card-body p-md">
            <div class="widget-media">
              <span class="m-r-md widget-background has-text-link">
                <i class="fas fa-hdd"></i>
              </span>
              <div class="media-body">
                <h3 class="m-b-none has-text-black"><span class="m-l-none counter"><?php echo thousands_currency_format($installation_count, true)[0]; ?></span><?php echo thousands_currency_format($installation_count, true)[1]; ?></h3>
                <p class="m-b-none has-text-grey-dark is-size-5-mobile is-size-6-5-tablet is-size-5-desktop shrink-text">Activation<?php echo return_s($installation_count); ?></p>
                <span class="has-text-grey-dark is-size-6">(<span class="counter"><?php echo thousands_currency_format($installation_count_active, true)[0]; ?></span><?php echo thousands_currency_format($installation_count_active, true)[1]; ?> active)</span>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div class="column">
      <div class="widget-stat widget-card has-shadow2 grow">
        <a href="<?php echo base_url(); ?>update_downloads">
          <div class="widget-card-body p-md">
            <div class="widget-media">
              <span class="m-r-md widget-background has-text-link">
                <i class="fas fa-download"></i>
              </span>
              <div class="media-body">
                <h3 class="m-b-none has-text-black"><span class="m-l-none counter"><?php echo thousands_currency_format($download_count, true)[0]; ?></span><?php echo thousands_currency_format($download_count, true)[1]; ?></h3>
                <p class="m-b-none has-text-grey-dark is-size-5-mobile is-size-6-5-tablet is-size-5-desktop shrink-text">Update Download<?php echo return_s($download_count); ?></p>
                <span class="has-text-grey-dark is-size-6">(<span class="counter"><?php echo thousands_currency_format($download_count_today, true)[0]; ?></span><?php echo thousands_currency_format($download_count_today, true)[1]; ?> today)</span>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div class="column">
      <div class="widget-stat widget-card has-shadow2 grow">
        <div class="widget-card-body p-md">
          <div class="widget-media">
            <span class="m-r-md widget-background has-text-link">
              <i class="fas fa-server"></i>
            </span>
            <div class="media-body">
              <h3 class="m-b-none has-text-black"><span class="m-l-none counter"><?php echo thousands_currency_format($api_call_count, true)[0]; ?></span><?php echo thousands_currency_format($api_call_count, true)[1]; ?></h3>
              <p class="m-b-none has-text-grey-dark is-size-5-mobile is-size-6-5-tablet is-size-5-desktop shrink-text">API Call<?php echo return_s($api_call_count); ?></p>
              <span class="has-text-grey-dark is-size-6">(<span class="counter"><?php echo thousands_currency_format($api_call_count_today, true)[0]; ?></span><?php echo thousands_currency_format($api_call_count_today, true)[1]; ?> today)</span>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
<?php if(!empty($demo_mode_enabled)): ?>
<article class="dashboard-alert-card" role="status" aria-live="polite">
  <div class="dashboard-alert-main">
    <span class="dashboard-alert-icon" aria-hidden="true"><i class="fas fa-flask"></i></span>
    <div class="dashboard-alert-content">
      <p class="dashboard-alert-text">Welcome to LicenseBox (v1.7.2) demo, few features are disabled. Got questions? mail us at <a href="mailto:sales@licensebox.app"><b>sales@licensebox.app</b></a>.</p>
    </div>
  </div>
</article>
<?php endif; ?>
<?php if($show_message && empty($demo_mode_enabled)):?>
<article class="dashboard-alert-card has-shadow2" role="status" aria-live="polite">
  <div class="dashboard-alert-main">
    <span class="dashboard-alert-icon" aria-hidden="true"><i class="fas fa-bullhorn"></i></span>
    <div class="dashboard-alert-content">
      <p class="dashboard-alert-text">
        <?php
          $dashboard_notice_name = trim((string) $this->session->userdata('fullname'));
          if ($dashboard_notice_name === '') {
            $dashboard_notice_name = trim((string) $this->session->userdata('username'));
          }
          if ($dashboard_notice_name === '') {
            $dashboard_notice_name = 'there';
          }
          $dashboard_notice_name = htmlspecialchars($dashboard_notice_name, ENT_QUOTES, 'UTF-8');
        ?>
        <?php $dashboard_message_variant = rand(1, 3); ?>
        <?php if($dashboard_message_variant === 1):?>
          Hi <?php echo $dashboard_notice_name; ?>! If LicenseBox is saving you time, a quick <a href="https://codecanyon.net/downloads"><b>5-star rating on Envato</b></a> helps us deliver faster improvements, stronger support, and more reliable updates.
        <?php elseif($dashboard_message_variant === 2):?>
          Hi <?php echo $dashboard_notice_name; ?>! Want LicenseBox integrated exactly for your workflow? Reach out at <a href="mailto:support@licensebox.app?subject=Custom Integration"><b>support@licensebox.app</b></a> and we will help you launch it smoothly.
        <?php else:?>
          Hi <?php echo $dashboard_notice_name; ?>! Stay ahead of releases and important notices by following <a href="https://www.twitter.com/licenseboxapp"><b>@LicenseBoxApp</b></a>, so you can plan updates with confidence.
        <?php endif; ?>
      </p>
    </div>
  </div>
</article>
<?php endif; ?>
<div class="columns dashboard-chart-grid">
  <div class="column is-one-third">
    <article class="tile is-child box has-shadow2 dashboard-chart-card">
        <p class="subtitle dashboard-card-title dashboard-card-title-material">Licenses Share</p>
        <div id="chartContainer" class="dashboard-chart-area"><div id="chart-loading"><center><i class="subtitle fa fa-spinner fa-spin"></i></center></div></div>
    </article>
  </div>
  <div class="column">
    <article class="tile is-child box has-shadow2 dashboard-chart-card">
        <p class="subtitle dashboard-card-title dashboard-card-title-material">New Licenses/Activations/Downloads (<?php echo date('F Y'); ?>)</p>
        <div id="chartContainer2" class="dashboard-chart-area"><div id="chart-loading2"><center><i class="subtitle fa fa-spinner fa-spin"></i></center></div></div>
    </article>
  </div>
</div>
<div class="columns is-multiline is-variable is-5 dashboard-bottom-widgets">
  <div class="column is-full-tablet is-two-thirds-desktop">
    <article class="message is-white has-shadow2 dashboard-activity-card">
      <div class="message-header dashboard-widget-header">
        <p class="dashboard-widget-title">
          <span>Activities (Past 24 hours)</span>
          <small class="tooltip is-tooltip-multiline is-tooltip-right" data-tooltip="Activities done by you will be marked with a 'done by <?php echo $this->session->userdata('fullname'); ?>' text. All other activities are completed by the System, Cron Job, or API."><i class="fas fa-question-circle"></i></small>
        </p>
        <a href="<?php echo base_url(); ?>activities" class="button is-small is-rounded is-link">View All</a>
      </div>
      <div id="inbox-messages" class="inbox-messages dashboard-activity-list" data-simplebar>
        <?php 
        if(!empty($activity_logs)):
          foreach($activity_logs as $log): ?>
        <div class="card has-default-shadows dashboard-activity-item-card">
          <div class="card-content dashboard-activity-item-content">
            <small class="dashboard-activity-time"><?php  $originalDate = $log['al_date'];
             $newDate = date($this->config->item('datetime_format'), strtotime($originalDate));
             echo $newDate; ?></small>
            <div class="dashboard-activity-text"><?php echo $log['al_log']; ?></div>
         </div>
       </div>
       <?php endforeach; 
       else: ?>
        <div class="card has-default-shadows dashboard-activity-item-card">
          <div class="card-content has-text-centered">
            <p>No new activity to show.</p>
          </div></div>
          <?php
        endif;
        ?>
      </div>
    </article>
  </div>
  <div class="column is-full-tablet is-one-third-desktop">
    <article class="message is-white has-shadow2 dashboard-api-health-card">
      <div class="message-header dashboard-widget-header">
        <p class="dashboard-widget-title">
          <span class="icon"><i class="fas fa-shield-alt"></i></span>
          <span>API Health Overview</span>
        </p>
      </div>
      <?php
      $api_health_label = !empty($api_health['label']) ? $api_health['label'] : 'Down';
      $api_health_icon = !empty($api_health['icon_class']) ? $api_health['icon_class'] : '';
      $api_health_text_class = !empty($api_health['text_class']) ? $api_health['text_class'] : 'has-text-danger';
      $api_health_status_tone = 'is-danger';
      if (strpos($api_health_text_class, 'success') !== false) {
        $api_health_status_tone = 'is-success';
      } elseif (strpos($api_health_text_class, 'warning') !== false) {
        $api_health_status_tone = 'is-warning';
      }
      if (empty($api_health_icon)) {
        $api_health_icon = ($api_health_status_tone === 'is-success') ? 'fa-check-circle' : 'fa-exclamation-triangle';
      }
      $api_health_detail = !empty($api_health['detail']) ? $api_health['detail'] : null;
      $support_subject = rawurlencode('API Response Time Optimization - LicenseBox');
      $support_body_text = "Hi LicenseBox Support,\r\n\r\n" .
        "We need help improving API response time for our server.\r\n" .
        "Current API health status: " . $api_health_label . "\r\n" .
        "Current response time (ms): " . (isset($api_health['response_time_ms']) && $api_health['response_time_ms'] !== null ? (int) $api_health['response_time_ms'] : 'N/A') . "\r\n\r\n" .
        "Please share recommendations and support options.\r\n";
      $support_body = rawurlencode($support_body_text);
      ?>
      <div class="message-body dashboard-api-health-body">
        <div class="dashboard-health-row">
          <p class="dashboard-health-label">API Status</p>
          <div class="dashboard-health-value dashboard-api-health-status">
            <span class="tag is-rounded dashboard-status-chip <?php echo $api_health_status_tone; ?>">
              <span class="icon is-small dashboard-status-chip-icon">
                <i class="fas <?php echo $api_health_icon; ?>"></i>
              </span>
              <span><?php echo $api_health_label; ?></span>
            </span>
          </div>
        </div>
        <div class="dashboard-health-row">
          <p class="dashboard-health-label">Response Time</p>
          <?php if (isset($api_health['response_time_ms']) && $api_health['response_time_ms'] !== null): ?>
          <p class="dashboard-health-value dashboard-api-response-time"><span class="dashboard-api-response-number"><?php echo (int) $api_health['response_time_ms']; ?></span><span class="dashboard-api-response-unit">ms</span></p>
          <?php else: ?>
          <p class="dashboard-health-value dashboard-api-response-time">N/A</p>
          <?php endif; ?>
        </div>
        <?php if (!empty($api_health_detail) && $api_health_status_tone !== 'is-success'): ?>
        <div class="dashboard-health-row dashboard-health-row-stack">
          <p class="dashboard-health-label">Recommendation</p>
          <p class="dashboard-health-note"><?php echo $api_health_detail; ?></p>
          <a href="mailto:support@licensebox.app?subject=<?php echo $support_subject; ?>&body=<?php echo $support_body; ?>" class="button is-small is-warning is-light">
            Contact Support
          </a>
        </div>
        <?php endif; ?>
      </div>
    </article>
  </div>
</div>
</div>
</div>


