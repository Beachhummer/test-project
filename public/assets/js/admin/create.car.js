console.log('CREATE');
$('select#model').val('').trigger('change');
$('select#type').val('').trigger('change');
$('select#engine').val('').trigger('change');
$('select#transmission').val('').trigger('change');

/* const form = document.getElementById("add-car");

const success = (resp) => {
  console.log(resp);
};

const error = (resp) => {
  console.error(resp);
};

document.getElementById("submit").addEventListener("click", (e) => {
  e.preventDefault();
  const formData = new FormData(form);

  console.log("formData", formData);
  ajaxPostFormData("/admin/create/car", formData, success, error);
}); */
