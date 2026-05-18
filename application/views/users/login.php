<div class="container">  
<section class="hero is-fullheight">
    <div class="hero-body">
        <div class="container has-text-centered">
            <div class="column is-4 is-offset-4">
                <img src="<?php echo base_url(); ?>assets/images/logo-dark.svg" width="270" alt="LicenseBox" class="noselect">
                <p class="subtitle is-6 p-t-xs p-b-xs">Log in to your account.</p>
                <?php if($this->session->flashdata('login_status')): ?>
                    <?php $flash = $this->session->flashdata('login_status');
                    echo ' <div class="notification is-'.$flash['type'].'"><button class="delete"></button>'.$flash['message'].'</div>'; ?>
                <?php endif; ?>
                <div class="box">
                 <?php echo form_open('users/login', array('id' => 'login_form')); ?>
                 <div class="field">
                    <div class="control has-icons-left">
                        <input class="input is-medium" type="text" name="username" value="<?php echo set_value('username'); ?>" placeholder="Email or username" autocomplete="on" autofocus required>
                        <span class="icon is-small is-left"><i class="fas fa-user"></i></span>
                    </div>
                </div>
                <div class="field">
                    <div class="control has-icons-left">
                        <input class="input is-medium" type="password" name="password" value="<?php echo set_value('password'); ?>" placeholder="Password" autocomplete="on" required>
                        <span class="icon is-small is-left"><i class="fas fa-lock"></i></span>
                    </div>
                </div>
                <?php if (!empty($enable_2fa)) { ?>
                <div class="field">
                    <label class="label">Two-Factor Authentication Code</label>
                    <div class="control">
                        <div class="columns is-mobile is-gapless">
                            <?php for ($i = 1; $i <= 6; $i++): ?>
                                <div class="column is-2">
                                    <input id="otpBox<?php echo $i; ?>" class="otpBox input is-medium has-text-centered" type="text" maxlength="1" placeholder="&#8226;" oninput="digitValidate(this)" onkeyup="onKeyUpEvent(<?php echo $i; ?>, event)" onfocus="onFocusEvent(<?php echo $i; ?>)">
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                    <p class="help has-text-centered p-t-xs">Enter the 6-digit code from your authenticator app.</p>
                </div>
                <input type="hidden" name="2fa_code" id="2fa_code">
                <?php } ?>
                <button type="submit" id="login_form_submit" class="button is-block is-link is-medium is-fullwidth">Login</button>
                <?php echo form_close(); ?>
                <p class="p-t-sm m-t-xs"><a href="<?php echo base_url();?>forgot_password" class="has-text-dark">Forgot your password?</a></p>
            </div>
        </div>
    </div>
</div>
</section>
</div>
<?php if (!empty($enable_2fa)) { ?>
<script>
function updateTwoFactorCode() {
    var twoFaCodeField = document.getElementById('2fa_code');
    if (!twoFaCodeField) {
        return;
    }
    var otpValues = '';
    document.querySelectorAll('.otpBox').forEach(function(input) {
        otpValues += input.value;
    });
    twoFaCodeField.value = otpValues;
}

function digitValidate(ele) {
    ele.value = ele.value.replace(/\D/g, '');
    updateTwoFactorCode();
}

function getOtpBoxElement(index) {
    return document.getElementById('otpBox' + index);
}

function onKeyUpEvent(index, event) {
    var eventCode = event.key;
    var currentElement = getOtpBoxElement(index);
    if (!currentElement) {
        return;
    }

    if (currentElement.value.length === 1) {
        if (index < 6) {
            var nextElement = getOtpBoxElement(index + 1);
            if (nextElement) {
                nextElement.focus();
            }
        } else {
            currentElement.blur();
        }
    } else if (eventCode === 'Backspace' && index > 1) {
        var previousElement = getOtpBoxElement(index - 1);
        if (previousElement) {
            previousElement.focus();
        }
    }
    updateTwoFactorCode();
}

function onFocusEvent(index) {
    for (var i = 1; i < index; i++) {
        var currentElement = getOtpBoxElement(i);
        if (currentElement && !currentElement.value) {
            currentElement.focus();
            return;
        }
    }
}
</script>
<?php } ?>
