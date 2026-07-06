const form = document.getElementById("studentForm");

form.addEventListener("submit", function(event) {

    event.preventDefault();

    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const phone = document.getElementById("phone").value;


    fetch("insert.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({ name: name, email: email, phone: phone })
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        form.reset();
    });

    // console.log(name);
    // console.log(email);
    // console.log(phone);

});