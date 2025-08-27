  const input = document.getElementById('profileInput');
  const preview = document.getElementById('profilePreview');
  const editBtn = document.getElementById('editBtn');
  const deleteBtn = document.getElementById('deleteBtn');

  const defaultImage = 'assets/images/avatar/03.jpg';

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
    }
  });

  deleteBtn.addEventListener('click', () => {
    input.value = '';
    preview.src = defaultImage;
  });