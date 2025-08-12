<div class="container bg-light p-4">
    <h3 class="mb-4">Upload Documents</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form id="imageUploadForm" action="{{ route('student.form.save', ['step' => $step]) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <!-- Photo Upload -->
            <div class="col-md-6 mb-3">
                <label for="photo" class="form-label">Photo <span class="text-danger">*</span></label>
                <input type="hidden" name="dbphoto" value="{{ $uploadDetail->photo ?? '' }}">
                <div class="input-group">
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/jpeg,image/png" {{ isset($uploadDetail) && $uploadDetail->photo ? '' : 'required' }}>
                    <button type="button" class="btn btn-primary" onclick="uploadFile('photo', 'photoPreviewBox', 'photoError', 'photoSuccess', 10, 500)">Upload</button>
                    
                </div>
                <div id="photoError" class="text-danger mt-2" style="display:none;"></div>
                <div id="photoSuccess" class="text-success mt-2" style="display:none;">Photo uploaded successfully!</div>
            </div>
            <div class="col-md-6 mb-3">
                <div id="photoPreviewBox" style="display:none;">
                    <h6>Photo Preview:</h6>
                    <img id="photoPreview" src="{{ $uploadDetail && $uploadDetail->photo ? asset('storage/' . $uploadDetail->photo) : '#' }}" alt="Photo Preview" class="img-thumbnail" style="width: 200px;" />
                </div>
            </div>

            <!-- Signature Upload -->
            <div class="col-md-6 mb-3">
                <label for="signature" class="form-label">Signature <span class="text-danger">*</span></label>
                <input type="hidden" name="dbsign" value="{{ $uploadDetail->signature ?? '' }}" >
                <div class="input-group">
                    <input type="file" class="form-control" id="signature" name="signature" accept="image/jpeg,image/png" {{ isset($uploadDetail) && $uploadDetail->signature ? '' : 'required' }}>
                    <button type="button" class="btn btn-primary" onclick="uploadFile('signature', 'signaturePreviewBox', 'signatureError', 'signatureSuccess', 10, 100)">Upload</button>
                </div>
                <div id="signatureError" class="text-danger mt-2" style="display:none;"></div>
                <div id="signatureSuccess" class="text-success mt-2" style="display:none;">Signature uploaded successfully!</div>
            </div>
            <div class="col-md-6 mb-3">
                <div id="signaturePreviewBox" style="display:none;">
                    <h6>Signature Preview:</h6>
                    <img id="signaturePreview" src="{{ $uploadDetail && $uploadDetail->signature ? asset('storage/' . $uploadDetail->signature) : '#' }}" ... style="width: 200px;"/>
                </div>
            </div>

            <!-- Degree Certificate Upload -->
            <div class="col-md-6 mb-3">
                <label for="degree_certificate" class="form-label">Degree Certificate <span class="text-danger">*</span> (PDF only)</label>
                <input type="hidden" name="dbcertificate" value="{{ $uploadDetail->degree_certificate ?? '' }}" >
                <div class="input-group">
                    <input type="file" class="form-control" id="degree_certificate" name="degree_certificate" accept="application/pdf" {{ isset($uploadDetail) && $uploadDetail->degree_certificate ? '' : 'required' }}>
                    <button type="button" class="btn btn-primary" onclick="uploadFile('degree_certificate', 'degreePreviewBox', 'degreeError', 'degreeSuccess', 100, 1024)">Upload</button>
                </div>
                <div id="degreeError" class="text-danger mt-2" style="display:none;"></div>
                <div id="degreeSuccess" class="text-success mt-2" style="display:none;">Degree certificate uploaded successfully!</div>
            </div>
            <div class="col-md-6 mb-3">
                <div id="degreePreviewBox" style="display:none;">
                    <h6>Degree Certificate Preview:</h6>
                    <!--<embed src="#" id="pdfPreview" type="application/pdf" style="width: 400px; height: 200px;" />-->
                    <embed id="pdfPreview" src="{{ $uploadDetail && $uploadDetail->degree_certificate ? asset('storage/' . $uploadDetail->degree_certificate) : '#' }}" ... style="width: 400px; height: 250px;"/>
                </div>
            </div>
        </div>

        <div class="col-md-12 d-flex justify-content-between p-3">
            <a href="{{ route('student.form.show', 'address') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Save & Next</button>
        </div>
    </form>
</div>

<script>
    function uploadFile(inputId, previewBoxId, errorId, successId, minSizeKB, maxSizeKB) {
        const fileInput = document.getElementById(inputId);
        const file = fileInput.files[0];
        const errorDiv = document.getElementById(errorId);
        const successDiv = document.getElementById(successId);
        const previewBox = document.getElementById(previewBoxId);
        const isImage = (inputId === 'photo' || inputId === 'signature');

        errorDiv.style.display = 'none';
        successDiv.style.display = 'none';
        previewBox.style.display = 'none';

        if (file) {
            const fileSizeKB = file.size / 1024;
            const fileType = file.type;

            if (fileSizeKB < minSizeKB || fileSizeKB > maxSizeKB) {
                errorDiv.innerText = `File size must be between ${minSizeKB}KB and ${maxSizeKB}KB.`;
                errorDiv.style.display = 'block';
                return;
            }

            if (isImage && !['image/jpeg', 'image/png'].includes(fileType)) {
                errorDiv.innerText = 'File must be a JPG or PNG image.';
                errorDiv.style.display = 'block';
                return;
            }

            if (!isImage && fileType !== 'application/pdf') {
                errorDiv.innerText = 'File must be a PDF document.';
                errorDiv.style.display = 'block';
                return;
            }

            if (isImage) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById(inputId + 'Preview').src = e.target.result;
                    previewBox.style.display = 'block';
                    successDiv.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                document.getElementById('pdfPreview').src = URL.createObjectURL(file);
                previewBox.style.display = 'block';
                successDiv.style.display = 'block';
            }
        }
    }
</script>

<script>
    window.onload = function () {
        if ("{{ $uploadDetail->photo ?? '' }}") document.getElementById('photoPreviewBox').style.display = 'block';
        if ("{{ $uploadDetail->signature ?? '' }}") document.getElementById('signaturePreviewBox').style.display = 'block';
        if ("{{ $uploadDetail->degree_certificate ?? '' }}") document.getElementById('degreePreviewBox').style.display = 'block';
    };
</script>

<style>
    .text-danger {
        color: red !important;
    }
    .text-success {
        color: green !important;
    }
</style>
