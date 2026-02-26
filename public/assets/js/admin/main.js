$('select.select2bs4').select2({
  theme: 'bootstrap4',
  placeholder: "select...",
});

const ajaxPost = (url, data, success = _ => { }, error = _ => { }) => {
  return $.ajax({
    url: url,
    data: data,
    method: 'POST',
    success,
    error,
  })
}

const ajaxPostFormData = (url, formData, success = () => { }, error = () => { }) => {
  return $.ajax({
    url: url,
    type: 'POST',
    data: formData,
    processData: false,
    contentType: false,
    success,
    error
  });
};
