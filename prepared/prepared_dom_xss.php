<!DOCTYPE html>
<html>

<head>

    <meta charset="UTF-8">

    <title>DOM XSS Demo</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-body">

            <h2>

                Thông báo hệ thống

            </h2>

            <div id="message"
                 class="alert alert-info">

            </div>

        </div>

    </div>

</div>

<script>

const params = new URLSearchParams(window.location.search);

const message = params.get("message");

if(message){

    document.getElementById("message").innerHTML = message;

}

</script>

</body>
</html>