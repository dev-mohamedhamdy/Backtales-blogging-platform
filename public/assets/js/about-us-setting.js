

// editor
var postForm = document.querySelector('#post-form');

postForm.addEventListener('submit', function () {
  var hiddenInputEn = document.querySelector('#hidden-input-en');
  var hiddenInputAr = document.querySelector('#hidden-input-ar');

  if (hiddenInputEn) {
    hiddenInputEn.value = document.querySelector('#quilleditor-en').innerHTML;    
    
  }

  if (hiddenInputAr) {
    hiddenInputAr.value = document.querySelector('#quilleditor-ar').innerHTML;    
    
  }
});
