<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Chunked File Upload</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css" integrity="sha512-... integrity hash ..." crossorigin="anonymous" referrerpolicy="no-referrer" />
        <link href="filepond.css" rel="stylesheet" />
    </head>
    <body>
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            {{-- You can also handle error messages similarly --}}
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="container">
            <form action="{{ route('uploadchunks') }}" class="dropzone" id="my-dropzone">
                @csrf
                <input type="file" name="file">
            </form>

            <form action="{{ route('csv_upload_crypto') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="">Upload CSV</label><br>
                <input type="file" name="csv_file">
                <button type="submit">Submit</button>
            </form>
        </div>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/dropzone@5.9.3/dist/min/dropzone.min.js"></script>
        <script src="filepond.js"></script>

        {{-- <script>
            // Disable Dropzone's auto-discovery if you're initializing manually
            Dropzone.autoDiscover = false;

            // Configure Dropzone
            var myDropzone = new Dropzone("#my-dropzone", {
                paramName: "file", // The name of the file input field
                chunking: true,    // Enable chunking
                forceChunking: true, // Force chunking even for small files
                parallelUploads: 1,  // Only upload one chunk/file at a time
                chunkSize: 1000000,  // Chunk size in bytes (1MB). Must be less than your PHP limits.
                maxFilesize: 20000,  // Max file size in MB (e.g., 20GB)
                timeout: 180000,

                // Listeners/Events
                init: function() {
                    this.on("sending", function(file, xhr, formData) {
                        // Append CSRF token and other necessary data
                        formData.append("_token", $('meta[name="csrf-token"]').attr('content'));
                    });
                    this.on("success", function(file, response) {
                        console.log('Chunk/File upload successful:', response);
                        // Check if the server response indicates the file is fully merged/complete
                        if (response.status === 'complete') {
                            alert("File upload and merge complete!");
                            // You can remove the file thumbnail or redirect here
                            myDropzone.removeFile(file);
                        }
                    });
                    this.on("error", function(file, message) {
                        alert('Upload Error: ' + message);
                        console.error('Upload Error:', message);
                    });
                }
            });
        </script> --}}

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    // Get a reference to the file input element
                    const inputElement = document.querySelector('input[type="file"]');

                    // Create a FilePond instance
                    const pond = FilePond.create(inputElement, {
                        chunkUploads: true,
                        chunkSize: 2000000,
                        server: {
                            url: '{{ route('uploadchunks') }}',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        },
                        onprocessfile: (error, file) => {
                            if(!error) {
                                console.log('File Processed: ', file.file.name);
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1000);
                            }
                        }
                    });
                })
            </script>
        @endpush
    </body>
</html>