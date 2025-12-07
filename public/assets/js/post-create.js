// Tag Input
const tagBox = document.getElementById("tag-box");
const input = document.getElementById("tag-input-field");
let tags = [];

document.addEventListener('DOMContentLoaded', () => {
  tags = Array.from(tagBox.querySelectorAll('.tag'))
    .map(el => el.textContent.replace('×', '').trim())
    .filter(t => t.length);

  renderTags();
});

// ---------- Sync hidden inputs (single source of truth) ----------
function syncHiddenInputs() {
  // Remove all existing hidden inputs for tags
  tagBox.querySelectorAll('input[type="hidden"][name="tags[]"]').forEach(el => el.remove());

  // If there are no tags, create one empty hidden input
  // This allows Laravel to detect the field and run validation
  if (tags.length === 0) {
    const empty = document.createElement('input');
    empty.type = 'hidden';
    empty.name = 'tags[]';
    empty.value = ''; // Empty value to trigger validation on backend
    tagBox.appendChild(empty);
    return;
  }

  // Otherwise, create one hidden input per tag
  tags.forEach(tag => {
    const hiddenInput = document.createElement("input");
    hiddenInput.type  = "hidden";
    hiddenInput.name  = "tags[]";
    hiddenInput.value = tag;
    tagBox.appendChild(hiddenInput);
  });
}

// ---------- Render tags ----------
function renderTags() {
  // Clean invalid values from the array
  tags = tags.filter(t => t && String(t).trim().length);

  // Remove existing tag elements from UI
  tagBox.querySelectorAll(".tag").forEach(el => el.remove());

  // Rebuild tag UI elements
  tags.forEach((tag) => {
    const tagEl = document.createElement("span");
    tagEl.className = "tag";
    tagEl.innerHTML = `<span class="remove-tag" title="Remove">&times;</span>${tag}`;

    // Remove tag on click
    tagEl.querySelector(".remove-tag").addEventListener('click', () => {
      const realIndex = tags.indexOf(tag);
      if (realIndex > -1) {
        tags.splice(realIndex, 1);
        syncHiddenInputs(); // Sync hidden inputs after removal
        renderTags();
      }
    });

    // Insert tag before the input field
    tagBox.insertBefore(tagEl, input);
  });

  // Ensure the input always stays inside the tag box
  if (!tagBox.contains(input)) tagBox.appendChild(input);

  // Sync hidden inputs after rendering
  syncHiddenInputs();
}

// ---------- Input filtering ----------
input.addEventListener("input", function () {
  // Allow only letters, numbers, and underscore
  this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '').slice(0, 50);
});

// ---------- Add tag on Enter or comma ----------
input.addEventListener("keydown", function (e) {
  if (e.key === "Enter" || e.key === ",") {
    e.preventDefault();

    const newTag = input.value
      .trim()
      .toLowerCase()
      .replace(/[^a-z0-9_]/g, '')
      .replace(/,+$/, '');

    // Prevent empty, duplicate tags or exceeding the limit
    if (!newTag || tags.includes(newTag) || tags.length >= 14) {
      input.value = "";
      return;
    }

    tags.push(newTag);
    input.value = "";
    renderTags(); // renderTags internally syncs hidden inputs
  }
});

// ---------- On page load ----------
document.addEventListener('DOMContentLoaded', () => {
  // Remove any empty hidden input that may exist in Blade
  tagBox.querySelectorAll('input[type="hidden"][name="tags[]"]').forEach(el => {
    if (!el.value) el.remove();
  });

  // If you want to load old tags from Blade, example:
  // const initial = JSON.parse(tagBox.getAttribute('data-initial-tags') || '[]');
  // tags = Array.isArray(initial) ? initial.filter(t => t) : [];
  // renderTags();

  // Ensure input exists and initialize hidden inputs
  if (!tagBox.contains(input)) tagBox.appendChild(input);
  syncHiddenInputs();
});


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



// image Input  

document.addEventListener("DOMContentLoaded", function () {
  const imageInput = document.getElementById('image-input');
  const previewImg = document.getElementById('preview-img');
  const removeBtn = document.getElementById('remove-btn');
  const removeLink = document.getElementById('remove-image');

  imageInput.addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();

      reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewImg.style.display = 'block';
        removeBtn.style.display = 'block';
      };

      reader.readAsDataURL(file);
    }
  });

  removeLink.addEventListener('click', function (e) {
    e.preventDefault();

    previewImg.style.display = 'none';
    removeBtn.style.display = 'none';
    imageInput.value = ""; 
  });
});
