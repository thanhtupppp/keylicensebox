<div class="container is-fluid main_body"> 
<div class="section">
  <h1 class="title">
    <?php echo $title; ?>
  </h1>
  <?php echo generate_breadcrumb($title); ?>
  <?php if($this->session->flashdata('user_status')){
    $flash = $this->session->flashdata('user_status');
    echo '<div class="notification is-'.$flash['type'].'"><button class="delete"></button>'.$flash['message'].'</div>'; 
    if($flash['type']=='success'){
      echo '<script>setTimeout(function(){document.getElementsByClassName("notification")[0].style.display="none";},4000);</script>';
    } 
  } ?>
<div class="columns">
<div class="column">
  <div class="box">
    <?php 
    $hidden = array('type' => 'general'); 
    echo form_open('account_settings', array('id' => 'account_settings_form'), $hidden); ?>
    <div class="form-layout">
      <div class="form-section">
        <h2 class="form-section-title">Profile Identity</h2>
        <div class="field">
          <label class="label">Full Name</label>
          <div class="control">
            <input class="input" type="text" name="full_name" maxlength="255" value="<?php echo $user['au_name']; ?>" placeholder="Enter your name" required>
          </div>
        </div>
        <div class="field">
          <label class="label">Username</label>
          <div class="control">
            <input class="input" type="text" name="username" maxlength="255" minlength="5" value="<?php echo $user['au_username']; ?>" placeholder="Enter your username" required>
          </div>
        </div>
        <div class="field">
          <label class="label">Email <small class="tooltip is-tooltip-right inline-help-tooltip" data-tooltip="Password reset emails will be sent to this email."><i class="fas fa-question-circle"></i></small></label>
          <div class="control">
            <input class="input" type="email" name="email" maxlength="255" value="<?php echo $user['au_email']; ?>" placeholder="Enter your Email" required>
          </div>
        </div>
      </div>

      <?php if (!empty($supports_2fa)) { ?>
      <div class="form-section">
        <h2 class="form-section-title">Security</h2>
        <div class="field p-t-xs">
          <input class="is-checkradio is-success" type="checkbox" name="enable_2fa" id="enable_2fa" <?php echo ($is_2fa_secret === true ? 'checked' : null) ?>>
          <label for="enable_2fa" class="checkradio-label-tight">Enable Two-Factor Authentication (2FA)</label>
        </div>
        <div class="field" id="2fa_content" style="<?php echo ($is_2fa_secret === true ? null : 'display: none;') ?>">
          <input type="hidden" name="google_2fa_secret" value="<?php echo $google_2fa_secret; ?>">
          <div class="box is-shadowless" style="border: 1px solid rgba(17, 24, 39, 0.08); background: #fafbfc;">
            <div class="columns is-vcentered">
              <div class="column is-5 has-text-centered">
                <figure class="image is-inline-block" style="background: #fff; padding: 8px; border-radius: 10px; box-shadow: 0 8px 18px rgba(17, 24, 39, 0.08);">
                  <img src="<?php echo $google_2fa_qr; ?>" alt="QR Code" class="account-2fa-qr" style="width: 160px; height: 160px;">
                </figure>
                <p class="is-size-7 has-text-grey mt-2">Scan with your authenticator app</p>
              </div>
              <div class="column is-7">
                <p class="is-size-7 has-text-grey mb-1">Setup Key</p>
                <p class="is-family-monospace is-size-5 has-text-weight-bold" style="letter-spacing: 0.04em;">
                  <?php echo $google_2fa_secret; ?>
                </p>
                <div class="field m-t-md">
                  <label class="label">Confirm Code</label>
                  <div class="control">
                    <input class="input" type="text" name="2fa_confirm_code" maxlength="6" pattern="[0-9]{6}" placeholder="6-digit code" autocomplete="one-time-code">
                  </div>
                </div>
                <p class="help mt-2">Save changes to enable.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <?php } ?>

      <div class="form-section form-actions">
        <div class="field is-grouped">
          <div class="control">
            <button type="submit" id="account_settings_form_submit" class="button is-link">Save Changes</button>
          </div>
        </div>
      </div>
    </div>
  </form>
  </div>
</div>
<div class="column">
<div class="box">
  <?php 
  $hidden = array('type' => 'password'); 
  echo form_open('account_settings', array('id' => 'account_settings2_form'), $hidden); ?>
  <div class="form-layout">
    <div class="form-section">
      <h2 class="form-section-title">Password Change</h2>
      <div class="field">
        <label class="label">Current Password <span toggle="#current_password" class="tag toggle-password is-link is-rounded">show</span></label>
        <div class="control">
          <input class="input" type="password" id="current_password" name="current_password" minlength="8" value="" placeholder="Enter your current password" required>
        </div>
      </div>
      <div class="field">
        <label class="label">New Password <span toggle="#new_password" class="tag toggle-password is-link is-rounded">show</span></label>
        <div class="control">
          <input class="input" type="password" id="new_password" name="new_password" minlength="8" value="" placeholder="Enter new password" required>
        </div>
      </div>
    </div>
    <div class="form-section form-actions">
      <div class="field is-grouped">
        <div class="control">
          <button type="submit" id="account_settings2_form_submit" class="button is-link">Change Password</button>
        </div>
      </div>
    </div>
  </div>
  </form>
</div>
</div>
</div> 
</div>
</div>
