<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>AI Image Detector</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea, #764ba2);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .preview-img {
            max-width: 100%;
            border-radius: 10px;
            margin-top: 10px;
        }

        #loader {
            display: none;
        }

        @media (max-width:768px) {

            body {
                align-items: flex-start;
            }

            .card {
                margin-top: 30px;
            }

        }
    </style>

</head>

<body>

    <div class="container">
        <div class="row justify-content-center">

            <div class="col-lg-8 col-md-10">

                <div class="card p-4">

                    <h3 class="text-center mb-2">AI Image Detector</h3>

                    <p class="text-center text-muted mb-4">
                        Upload an image to check whether it is <strong>AI Generated</strong> or an
                        <strong>Original Photo</strong>. The system analyzes textures,
                        lighting patterns and AI artifacts.
                    </p>

                    <div class="row g-4">

                        <div class="col-md-6">

                            @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endif

                            <form action="/detect" method="POST" enctype="multipart/form-data" onsubmit="showLoader()">
                                @csrf

                                <div class="mb-3">

                                    <label class="form-label">Upload Image</label>

                                    <input type="file" name="image" class="form-control">

                                    @error('image')
                                    <div class="text-danger mt-1">{{ $message }}</div>
                                    @enderror

                                </div>

                                <button class="btn btn-primary w-100">
                                    Detect Image
                                </button>

                            </form>

                            <div id="loader" class="text-center mt-3">

                                <div class="spinner-border text-primary"></div>

                                <p class="mt-2">Analyzing Image...</p>

                            </div>

                            @if(isset($description))

                            <div class="mt-3">

                                <h6>Analysis</h6>

                                <p>{{ $description }}</p>

                            </div>

                            @endif

                        </div>

                        <div class="col-md-6">

                            @if(isset($image))

                            <div class="text-center">

                                <h5>Uploaded Image</h5>

                                <img src="{{ asset('uploads/'.$image) }}" class="preview-img">

                            </div>

                            @endif


                            @if(isset($result))

                            <div class="alert alert-success mt-3 text-center">

                                <strong>{{ $result }}</strong>

                            </div>

                            @endif




                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <script>
        function showLoader() {
            document.getElementById("loader").style.display = "block";
        }
    </script>

</body>

</html>