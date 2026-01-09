
// editor setting
window.onload = function() {
  var toolbarOptions = [
      ['bold', 'italic', 'underline', 'strike'],       
      ['blockquote', 'code-block'],                  
      [{ 'header': 1 }, { 'header': 2 }, { 'header': 3 }],
      [{ 'list': 'ordered'}, { 'list': 'bullet' }],     
      [{ 'script': 'sub'}, { 'script': 'super' }],    
      [{ 'indent': '-1'}, { 'indent': '+1' }],        
      [{ 'direction': 'rtl' }], 
      [{ 'header': [1, 2, 3, 4, 5, 6, false] }],       
      [{ 'color': [] }, { 'background': [] }],         
      [{ 'font': [] }],                                
      [{ 'align': [] }],                             
      ['clean'],                                     
      ['link', 'video'],                    
  ];

  
  var quill = new Quill('#quilleditor-en', {
      modules: {
          syntax: true,
          toolbar: toolbarOptions
      },
      theme: 'snow'
  });

  quill = new Quill('#quilleditor-ar', {
      modules: {
          syntax: true,
          toolbar: toolbarOptions
      },
      theme: 'snow'
  });
};


// Manage editor value correctly (Quill)
const postForm = document.querySelector('#post-form');

postForm.addEventListener('submit', function () {

    const hiddenInputEn = document.querySelector('#hidden-input-en');
    const hiddenInputAr = document.querySelector('#hidden-input-ar');

    // EN content
    const editorEn = document.querySelector('#quilleditor-en .ql-editor');
    if (hiddenInputEn && editorEn) {
        hiddenInputEn.value = editorEn.innerHTML.trim();
    }

    // AR content
    const editorAr = document.querySelector('#quilleditor-ar .ql-editor');
    if (hiddenInputAr && editorAr) {
        hiddenInputAr.value = editorAr.innerHTML.trim();
    }
});