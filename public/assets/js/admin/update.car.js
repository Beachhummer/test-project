console.log("UPDATE");
$("select#model").trigger("change");
$("select#type").trigger("change");
$("select#engine").trigger("change");
$("select#transmission").trigger("change");

const success = (resp) => {
    if (resp.success) location.reload();
};

const error = (resp) => {
    console.error(resp);
};

document.getElementById("remove-image").addEventListener("click", (e) => {
    e.preventDefault();
    const carId = e.target.dataset.id;
    const token = document.querySelector('input[name="_token"]').value;
    ajaxPost(
        `/admin/remove/car-image/${carId}`,
        { _token: token },
        success,
        error,
    );
});
