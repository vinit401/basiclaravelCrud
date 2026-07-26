<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Edit Student</title>

     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

     <div class="container mt-5">
          <div class="col-md-8">

               <h2>Edit Student</h2>

               <form action="{{ route('update', $student->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                         <label>Name</label>
                         <input type="text" name="name" class="form-control" value="{{ $student->name }}">
                    </div>

                    <div class="mb-3">
                         <label>Email</label>
                         <input type="email" name="email" class="form-control" value="{{ $student->email }}">
                    </div>

                    <div class="mb-3">
                         <label>Password</label>
                         <input type="text" name="password" class="form-control" value="{{ $student->password }}">
                    </div>

                    <button class="btn btn-primary">Update</button>

               </form>
          </div>
     </div>

</body>

</html>