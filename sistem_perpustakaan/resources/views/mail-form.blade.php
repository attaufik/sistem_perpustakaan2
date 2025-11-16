<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Email</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h2>Kirim Email Selamat Datang</h2>
                    </div>
                    <div class="card-body">
                        <form id="emailForm">
                            @csrf
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Kirim Email</button>
                        </form>
                        <div id="result" class="mt-3" style="display:none;"></div>
                    </div>
                </div>
                
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>Fitur Tambahan</h3>
                    </div>
                    <div class="card-body">
                        <button id="createDemoBtn" class="btn btn-secondary">Buat Demo Users</button>
                        <button id="sendBulkBtn" class="btn btn-warning mt-2">Kirim Bulk Email</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#emailForm').on('submit', function(e) {
                e.preventDefault();
                
                $.ajax({
                    url: '/send-welcome-email',
                    method: 'POST',
                    data: {
                        '_token': $('input[name=_token]').val(),
                        'name': $('#name').val(),
                        'email': $('#email').val()
                    },
                    success: function(response) {
                        $('#result').html('<div class="alert alert-success">' + response.message + '</div>');
                        $('#result').show();
                        $('#emailForm')[0].reset();
                    },
                    error: function(xhr) {
                        $('#result').html('<div class="alert alert-danger">Error: ' + xhr.responseJSON.message + '</div>');
                        $('#result').show();
                    }
                });
            });
            
            $('#createDemoBtn').on('click', function() {
                $.get('/create-demo-users', function(response) {
                    $('#result').html('<div class="alert alert-info">' + response.message + '</div>');
                    $('#result').show();
                });
            });
            
            $('#sendBulkBtn').on('click', function() {
                $.post('/send-bulk-emails', {
                    '_token': $('input[name=_token]').val()
                }, function(response) {
                    $('#result').html('<div class="alert alert-success">' + response.message + '</div>');
                    $('#result').show();
                });
            });
        });
    </script>
</body>
</html>