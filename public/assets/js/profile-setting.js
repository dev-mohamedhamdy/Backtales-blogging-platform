  // ================ Profile image start ================ //
  const input = document.getElementById('profileInput');
  const preview = document.getElementById('profilePreview');
  const editBtn = document.getElementById('editBtn');
  const deleteBtn = document.getElementById('deleteBtn');
  const defaultImage = document.querySelector('meta[name="default-image"]').getAttribute('content');

  editBtn.addEventListener('click', () => {
    input.click();
  });

  input.addEventListener('change', () => {
    const file = input.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = e => {
        preview.src = e.target.result;
      };
      reader.readAsDataURL(file);
      deleteBtn.classList.remove('d-none');
      $('input[name="has_delete_image"]').attr('value', false)
    }
  });

  deleteBtn.addEventListener('click', () => {
    input.value = '';
    preview.src = defaultImage;
    deleteBtn.classList.add('d-none');
    $('input[name="has_delete_image"]').attr('value', true)
    $('#profileBtnSubmit').prop('disabled', false);
  });
  
  if(defaultImage != preview.src){
    deleteBtn.classList.remove('d-none');
  }
// ================ Profile image end ================= //


  
// ================ ajax setup start ================= //
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
  });

  function fetchAdminSettings(formData, returnValues , reloadContent = false, runMessage = true){
    let updateProfileRoute = $('meta[name="update-profile-route"]').attr('content');
    $.ajax({
      url: updateProfileRoute,
      type: 'POST',
      data: formData,
      processData: false,
      contentType: false,
      cache: false,
      success: function (response) {                        
          if(response.status == false){
            $.each(response.errors, function(key, value){
              $("#" + key + "_error").removeClass('d-none').html(value[0])
            })
          }
          if(response){
            if(response.status != false){
              if(runMessage){
                laravelNotify(response.type, response.title, response.message)
              }
              $(".error-ms").addClass('d-none');
            }
            if(reloadContent){
              $("#profile-card").load(window.location.pathname + " #profile-card > *");
              $(".avatar-container").load(window.location.pathname + " .avatar-container > *");
              $("#nav-admin-info").load(window.location.pathname + " #nav-admin-info > *");
            }
            
          }
      },
      error: function (xhr) {
          console.log(xhr);
      }
    });
    return returnValues;
  }
// ================ ajax setup end =================== //




// ================ handling inputs changes start ================= //
function isFormChanged(data, originalData) {
    let isChanged = false;

    $.each(data, function(index, value) {
    let $field = $(value.input + "[name=" + value.name + "]");

        if ($field.attr("type") === "radio") {
          if ($field.filter(":checked").val() != originalData[value.name]) {
              isChanged = true;
              return false; // stop loop
          }
          return; // continue
        }


        if ($field.attr("type") === "file") {
            if ($field[0].files.length > 0) {
                isChanged = true;
                return false; // stop loop
            }
            return; // continue
        }

        let inputValue = $field.val().trim();
        let originalValue = originalData[value.name];

        if (inputValue !== originalValue) {
            isChanged = true;
            return false; // stop loop early
        }
    });    
    return isChanged;
    
}

//                    ### MAIN ###
let originalData = {
  f_name: $('input[name="f_name"]').val(),
  l_name: $('input[name="l_name"]').val(),
  personal_info: $('textarea[name="personal_info"]').val(),
  gender: $('input[name="gender"]:checked').val(),
  image: $('input[name="image"]').val(),
  address: $('input[name="address"]').val(),
  state: $('input[name="state"]').val(),
  facebook_url: $('input[name="facebook_url"]').val(),
  linkedin_url: $('input[name="linkedin_url"]').val(),
  twitter_url: $('input[name="twitter_url"]').val(),
  current_password: $('input[name="current_password"]').val(),
  password: $('input[name="password"]').val(),
  password_confirmation: $('input[name="password_confirmation"]').val(),
}


$('input, textarea').on('input change', function(){
  $('.error-ms').addClass('d-none');

  // proflie
  let resultOfProflieForm = isFormChanged([
      {input: 'input', name: 'image'},
      {input: 'input', name: 'f_name'},
      {input: 'input', name: 'l_name'},
      {input: 'textarea', name: 'personal_info'},
      {input: 'input', name: 'gender'}
  ], originalData);
  $('#profileBtnSubmit').prop('disabled', !resultOfProflieForm);

  // personal information
  let resultOfPersonalInfoForm = isFormChanged([
      {input: 'input', name: 'address'},
      {input: 'input', name: 'state'}
  ], originalData);
  $('#personalInfoBtnSubmit').prop('disabled', !resultOfPersonalInfoForm);

  // social links
  let resultOfSocialLinksForm = isFormChanged([
      {input: 'input', name: 'facebook_url'},
      {input: 'input', name: 'linkedin_url'},
      {input: 'input', name: 'twitter_url'}
  ], originalData);
  $('#socialLinksBtnSubmit').prop('disabled', !resultOfSocialLinksForm);
  
  // update password
  let resultOfUpdatePasswordForm = isFormChanged([
      {input: 'input', name: 'current_password'},
      {input: 'input', name: 'password'},
      {input: 'input', name: 'password_confirmation'}
  ], originalData);
  $('#updatePasswordBtnSubmit').prop('disabled', !resultOfUpdatePasswordForm);


})
// ================ handling inputs changes end =================== //


// ================# profile start #================= //
$('#profileForm').submit(function(e){
  e.preventDefault()
  $("button[type='submit']").prop('disabled', true);
  let formData = new FormData(this);
  formData.append('type', 'profile');
  originalData = fetchAdminSettings(
      formData,
      {
        f_name: $('input[name="f_name"]').val(),
        l_name: $('input[name="l_name"]').val(),
        personal_info: $('textarea[name="personal_info"]').val(),
        gender: $('input[name="gender"]:checked').val(),
        image: $('input[name="image"]').val(),
        address: $('input[name="address"]').val(),
        state: $('input[name="state"]').val(),
        facebook_url: $('input[name="facebook_url"]').val(),
        linkedin_url: $('input[name="linkedin_url"]').val(),
        twitter_url: $('input[name="twitter_url"]').val(),
        current_password: $('input[name="current_password"]').val(),
        password: $('input[name="password"]').val(),
        password_confirmation: $('input[name="password_confirmation"]').val(),
      }, 
  true);
  $('#profileBtnSubmit').prop('disabled', true);  
});
// ================# profile end #=================== //

// ================# personal information start #================= //
$('#personalInfoForm').submit(function(e){
  e.preventDefault()
  let formData = new FormData(this);
  formData.append('type', 'presonal_info');
  originalData = fetchAdminSettings(
      formData,
      {
        f_name: $('input[name="f_name"]').val(),
        l_name: $('input[name="l_name"]').val(),
        personal_info: $('textarea[name="personal_info"]').val(),
        gender: $('input[name="gender"]:checked').val(),
        image: $('input[name="image"]').val(),
        address: $('input[name="address"]').val(),
        state: $('input[name="state"]').val(),
        facebook_url: $('input[name="facebook_url"]').val(),
        linkedin_url: $('input[name="linkedin_url"]').val(),
        twitter_url: $('input[name="twitter_url"]').val(),
        current_password: $('input[name="current_password"]').val(),
        password: $('input[name="password"]').val(),
        password_confirmation: $('input[name="password_confirmation"]').val(),
      }, 
  true);
  $('#personalInfoBtnSubmit').prop('disabled', true);
});
// ================# personal information end #================= //

// ================# social links start #=================== //
$('#socialLinksForm').submit(function(e){
  e.preventDefault()
  let formData = new FormData(this);
  formData.append('type', 'social_links');
  originalData = fetchAdminSettings(
      formData,
      {
        f_name: $('input[name="f_name"]').val(),
        l_name: $('input[name="l_name"]').val(),
        personal_info: $('textarea[name="personal_info"]').val(),
        gender: $('input[name="gender"]:checked').val(),
        image: $('input[name="image"]').val(),
        address: $('input[name="address"]').val(),
        state: $('input[name="state"]').val(),
        facebook_url: $('input[name="facebook_url"]').val(),
        linkedin_url: $('input[name="linkedin_url"]').val(),
        twitter_url: $('input[name="twitter_url"]').val(),
        current_password: $('input[name="current_password"]').val(),
        password: $('input[name="password"]').val(),
        password_confirmation: $('input[name="password_confirmation"]').val(),
      });
  $('#socialLinksBtnSubmit').prop('disabled', true);
});
// ================# social links end #=================== //



// ================# update password start #=================== //
$('#updatePasswordForm').submit(function(e){
  e.preventDefault()
  let formData = new FormData(this);
  formData.append('type', 'update_password');

  $('input[name="current_password"]').val(null),
  $('input[name="password"]').val(null),
  $('input[name="password_confirmation"]').val(null),

  originalData = fetchAdminSettings(
      formData,
      {
        f_name: $('input[name="f_name"]').val(),
        l_name: $('input[name="l_name"]').val(),
        personal_info: $('textarea[name="personal_info"]').val(),
        gender: $('input[name="gender"]:checked').val(),
        image: $('input[name="image"]').val(),
        address: $('input[name="address"]').val(),
        state: $('input[name="state"]').val(),
        facebook_url: $('input[name="facebook_url"]').val(),
        linkedin_url: $('input[name="linkedin_url"]').val(),
        twitter_url: $('input[name="twitter_url"]').val(),
        current_password: $('input[name="current_password"]').val(),
        password: $('input[name="password"]').val(),
        password_confirmation: $('input[name="password_confirmation"]').val(),
      }, 
  true);
  $('#updatePasswordBtnSubmit').prop('disabled', true);
});
// ================# update password end #=================== //

// =============# notification and settings taps start #============== //
$('.setting-tap').on('change input', function(){
  let formData = {
    type: 'notification_and_setting_taps',
    name: $(this).attr('name') ,
    value: this.checked,
  }
  $.ajax({
    url: $('meta[name="update-profile-route"]').attr('content'),
    type: 'POST',
    data: formData,
  });
})
// =============# notification and settings taps end #================ //

