function validateForm() {
    let title = document.getElementById("title").value;

    if (title === "") {
        alert("Title is required!");
        return false;
    }
}