// ===================== Profile image start ===================== //
const input = document.getElementById('profileInput');
const preview = document.getElementById('profilePreview');
const editBtn = document.getElementById('editBtn');
const deleteBtn = document.getElementById('deleteBtn');

const defaultImage = document.querySelector('meta[name="default-image"]').getAttribute('content');
const defaultMale = document.querySelector('meta[name="default-avatar-male"]').getAttribute('content');
const defaultFemale = document.querySelector('meta[name="default-avatar-female"]').getAttribute('content');

let hasCustomAvatar = false;

editBtn.addEventListener('click', () => input.click());

input.addEventListener('change', () => {
  const file = input.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = e => { preview.src = e.target.result; };
    reader.readAsDataURL(file);

    hasCustomAvatar = true;
    deleteBtn.classList.remove('d-none');
    $('input[name="has_delete_avatar"]').val(false);

    $('#profileBtnSubmit').prop('disabled', false);
  }
});

deleteBtn.addEventListener('click', () => {
  input.value = '';
  hasCustomAvatar = false;

  const gender = $('input[name="gender"]:checked').val();
  if (gender == '1') {
    preview.src = defaultMale;
  } else if (gender == '0') {
    preview.src = defaultFemale;
  } else {
    preview.src = defaultImage;
  }

  deleteBtn.classList.add('d-none');
  $('input[name="has_delete_avatar"]').val(true);

  $('#profileBtnSubmit').prop('disabled', false);
});

// =====================  Gender Avatar Logic ===================== //
$('input[name="gender"]').on('change', function () {

  if (hasCustomAvatar) return;

  const gender = $(this).val();

  if (gender == '1' && preview.src == defaultFemale || preview.src == defaultImage) {
    preview.src = defaultMale;
  } else if (gender == '0' && preview.src == defaultMale || preview.src == defaultImage) {
    preview.src = defaultFemale;
  }

  $('#profileBtnSubmit').prop('disabled', false);
});
// ================================================================ //

if (defaultImage != preview.src) deleteBtn.classList.remove('d-none');
// ===================== Profile image end ======================= //


// ===================== Ajax Setup start ======================== //
$.ajaxSetup({
  url: $("meta[name='user_setting_update']").attr('content'),
  type: 'POST',
  processData: false,
  contentType: false,
  cache: false,
  headers: {
    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
  }
});
// ===================== Ajax Setup end ========================== //


// ===================== Submit buttons enable/disable system ===== //
// Generic "track changes" helper (same idea as your first code)
function isFormChanged(data, originalData) {
  let isChanged = false;

  $.each(data, function (index, value) {
    let $field = $(value.input + "[name='" + value.name + "']");

    // radio
    if ($field.attr("type") === "radio") {
      if ($field.filter(":checked").val() != originalData[value.name]) {
        isChanged = true; return false;
      }
      return;
    }

    // file: if user selected a file => changed
    if ($field.attr("type") === "file") {
      if ($field[0] && $field[0].files && $field[0].files.length > 0) {
        isChanged = true; return false;
      }
      return;
    }

    let inputValue = ($field.val() ?? '').toString().trim();
    let originalValue = (originalData[value.name] ?? '').toString();

    if (inputValue !== originalValue) {
      isChanged = true; return false;
    }
  });

  return isChanged;
}

// Snapshot initial values (used to disable buttons until change)
let originalData = {
  // profile
  f_name: $('input[name="f_name"]').val() || '',
  l_name: $('input[name="l_name"]').val() || '',
  personal_info: $('textarea[name="personal_info"]').val() || '',
  gender: $('input[name="gender"]:checked').val() || '',
  avatar: '',

  // personal info
  address: $('input[name="address"]').val() || '',
  state: $('input[name="state"]').val() || '',

  // social links
  facebook_url: $('input[name="facebook_url"]').val() || '',
  linkedin_url: $('input[name="linkedin_url"]').val() || '',
  twitter_url: $('input[name="twitter_url"]').val() || '',

  // password
  current_password: $('input[name="current_password"]').val() || '',
  password: $('input[name="password"]').val() || '',
  password_confirmation: $('input[name="password_confirmation"]').val() || '',

  // change email
  your_password: $('input[name="your_password"]').val() || '',
  new_email: $('input[name="new_email"]').val() || '',
};

// Disable all submit buttons initially (keeps original behavior)
$('#profileBtnSubmit,#personalInfoBtnSubmit,#socialLinksBtnSubmit,#updatePasswordBtnSubmit,#changeEmailBtnSubmit')
  .prop('disabled', true);

// Re-check on any input/textarea/select change
$(document).on('input change', 'input, textarea, select', function () {

  // profile (includes avatar file input + delete avatar flag)
  const profileChanged =
    isFormChanged([
      { input: 'input', name: 'profileInput' }, // file input by id is handled below
      { input: 'input', name: 'f_name' },
      { input: 'input', name: 'l_name' },
      { input: 'textarea', name: 'personal_info' },
      { input: 'input', name: 'gender' }
    ], originalData) || ($('input[name="has_delete_avatar"]').val() == 'true');

  // Detect file input by ID (since its name might be different)
  const hasAvatarFile = input && input.files && input.files.length > 0;

  $('#profileBtnSubmit').prop('disabled', !(profileChanged || hasAvatarFile));

  // personal info
  const personalChanged = isFormChanged([
    { input: 'input', name: 'address' },
    { input: 'input', name: 'state' }
  ], originalData);
  $('#personalInfoBtnSubmit').prop('disabled', !personalChanged);

  // social links
  const socialChanged = isFormChanged([
    { input: 'input', name: 'facebook_url' },
    { input: 'input', name: 'linkedin_url' },
    { input: 'input', name: 'twitter_url' }
  ], originalData);
  $('#socialLinksBtnSubmit').prop('disabled', !socialChanged);

  // update password
  const passwordChanged = isFormChanged([
    { input: 'input', name: 'current_password' },
    { input: 'input', name: 'password' },
    { input: 'input', name: 'password_confirmation' }
  ], originalData);
  $('#updatePasswordBtnSubmit').prop('disabled', !passwordChanged);

  // change email (if you have a submit button id for it)
  const emailChanged = isFormChanged([
    { input: 'input', name: 'your_password' },
    { input: 'input', name: 'new_email' }
  ], originalData);
  $('#changeEmailBtnSubmit').prop('disabled', !emailChanged);
});
// ===================== end enable/disable system ================ //


// ===================== Forms submit (same original flow) ========= //
function renderErrors(response) {
  $('.error-ms').addClass('d-none');
  if (response && response.status === false && response.errors) {
    $.each(response.errors, function (key, value) {
      $("#" + key + "_error").removeClass('d-none').html(value[0]);
    });
  }
}

function onSuccessCommon(response, reloadNav = false) {
  if (response && response.status !== false) {
    laravelNotify(response.type, response.title, response.message);
    $(".error-ms").addClass('d-none');
    if (reloadNav){
      $("#nav-admin-info").load(window.location.pathname + " #nav-admin-info > *");
    } 
  } else {
    renderErrors(response);
  }
}

// ====== profile settings start ====== //
$('#userProfileForm').submit(function (e) {
  e.preventDefault();
  $('#profileBtnSubmit').prop('disabled', true);

  let formData = new FormData(this);
  formData.append('type', 'profile');

  $.ajax({
    data: formData,
    success: function (response) {
      onSuccessCommon(response, true);
      if (response && response.status !== false) {
        // update baseline after successful save
        originalData.f_name = $('input[name="f_name"]').val() || '';
        originalData.l_name = $('input[name="l_name"]').val() || '';
        originalData.personal_info = $('textarea[name="personal_info"]').val() || '';
        originalData.gender = $('input[name="gender"]:checked').val() || '';
        $('input[name="has_delete_avatar"]').val(false);
      } else {
        $('#profileBtnSubmit').prop('disabled', false);
      }
    },
    error: function (xhr) {
      console.log(xhr);
      $('#profileBtnSubmit').prop('disabled', false);
    }
  });
});
// ====== profile settings end ======= //

// ====== Personal Info settings start ====== //
$('#userPersonalInfo').submit(function (e) {
  e.preventDefault();
  $('#personalInfoBtnSubmit').prop('disabled', true);

  let formData = new FormData(this);
  formData.append('type', 'presonal_info');

  $.ajax({
    data: formData,
    success: function (response) {
      onSuccessCommon(response);
      if (response && response.status !== false) {
        originalData.address = $('input[name="address"]').val() || '';
        originalData.state = $('input[name="state"]').val() || '';
      } else {
        $('#personalInfoBtnSubmit').prop('disabled', false);
      }
    },
    error: function (xhr) {
      console.log(xhr);
      $('#personalInfoBtnSubmit').prop('disabled', false);
    }
  });
});
// ====== Personal Info settings end ======= //

// ====== Social Linkes settings start ====== //
$('#userSocialLinkes').submit(function (e) {
  e.preventDefault();
  $('#socialLinksBtnSubmit').prop('disabled', true);

  let formData = new FormData(this);
  formData.append('type', 'social_links');

  $.ajax({
    data: formData,
    success: function (response) {
      onSuccessCommon(response);
      if (response && response.status !== false) {
        originalData.facebook_url = $('input[name="facebook_url"]').val() || '';
        originalData.linkedin_url = $('input[name="linkedin_url"]').val() || '';
        originalData.twitter_url = $('input[name="twitter_url"]').val() || '';
      } else {
        $('#socialLinksBtnSubmit').prop('disabled', false);
      }
    },
    error: function (xhr) {
      console.log(xhr);
      $('#socialLinksBtnSubmit').prop('disabled', false);
    }
  });
});
// ====== Social Linkes settings end ======= //

// ====== Update password settings start ====== //
$('#userUpdatePassword').submit(function (e) {
  e.preventDefault();
  $('#updatePasswordBtnSubmit').prop('disabled', true);

  let formData = new FormData(this);
  formData.append('type', 'update_password');

  $.ajax({
    data: formData,
    success: function (response) {
      if (response && response.status !== false) {
        $('.current_password_containter').removeClass('d-none');
        $('.create_password_ms').addClass('d-none');
        $('input[name="password_is_null"]').prop('checked', false);
        $('.passwordInput').val('');
        laravelNotify(response.type, response.title, response.message);
        $(".error-ms").addClass('d-none');

        // reset baseline for password fields
        originalData.current_password = '';
        originalData.password = '';
        originalData.password_confirmation = '';
      } else {
        renderErrors(response);
        $('#updatePasswordBtnSubmit').prop('disabled', false);
      }
    },
    error: function (xhr) {
      console.log(xhr);
      $('#updatePasswordBtnSubmit').prop('disabled', false);
    }
  });
});
// ====== Update password settings end ======= //

// ====== Change Email settings start ====== //
$('#userChangeEmail').submit(function (e) {
  e.preventDefault();
  $('#changeEmailBtnSubmit').prop('disabled', true);

  let formData = new FormData(this);
  formData.append('type', 'change_email');

  $.ajax({
    data: formData,
    success: function (response) {
      if (response && response.status !== false) {
        $("#nav-admin-info").load(window.location.pathname + " #nav-admin-info > *");
        laravelNotify(response.type, response.title, response.message);
        $('.passwordInput').val('');
        $(".error-ms").addClass('d-none');

        originalData.your_password = '';
        originalData.new_email = $('input[name="new_email"]').val() || '';
      } else {
        renderErrors(response);
        $('#changeEmailBtnSubmit').prop('disabled', false);
      }
    },
    error: function (xhr) {
      console.log(xhr);
      $('#changeEmailBtnSubmit').prop('disabled', false);
    }
  });
});
// ====== Change Email settings end ======= //

// ====== Privace settings start ====== //
$('.checkboxSetting').off('change').on('change', function () {
  if ($(this).attr('id') !== 'subscribeToNewsletter') {
    let formData = {
      type: 'privacy_settings',
      id: $(this).val(),
      value: $(this).is(':checked') ? 1 : 0,
    };
  
    $.ajax({
      data: formData,
      processData: true,
      contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
      cache: false,
      error: function (xhr) {
        console.log(xhr);
      }
    });
  }else{
    let switcher = $(this);
    let email = $(this).attr('value');

    
    if(switcher.prop('checked')){
      const subscription_store = $('meta[name="subscription-store"]').attr('content');
      $.ajax({
        url: subscription_store,
        processData: true,
        contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
        cache: true,
        headers: {
          'data-response': false
        },
        data: {
          email,
          type: 'user'
        },
        error: function (xhr) {
          console.log(xhr);
        }
      });
    }else{
      const subscription_destroy = $('meta[name="subscription-destroy"]').attr('content');
      $.ajax({
        url: subscription_destroy,
        type: 'DELETE',
        processData: true,
        contentType: 'application/x-www-form-urlencoded; charset=UTF-8',
        cache: true,
        headers: {
          'data-response': false
        },
        data: {
          email,
        },
        error: function (xhr) {
          console.log(xhr);
        }
      });
    }
  }
});
// ====== Privace settings end ======= //