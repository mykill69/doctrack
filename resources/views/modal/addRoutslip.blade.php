<div class="modal fade" id="routslip">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header bg-success text-center">
                <h3 class="modal-title w-100"><i class="fas fa-file-signature mr-2"></i>Create Routing Slip</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="routingSlipForm" method="POST" action="{{ route('storeSlip') }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="user_id" value="{{ auth()->user()->id }}">
                    <div class="mb-2 row">

                        <label class="dts-label" for="ctrl_no">Control Number<span class="req">*</span></label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fa fa-hashtag"></i>
                                </span>
                            </div>
                            <input type="number" class="form-control float-right" id="ctrl_no" name="ctrl_no"
                                placeholder="Control number" value="{{ old('ctrl_no') }}" required
                                aria-describedby="ctrlNoWarning">
                        </div>
                        {{-- ✅ Shown when this CTRL # was already created (checked while typing) --}}
                        <div id="ctrlNoWarning" class="alert alert-danger py-2 px-3 mb-2 w-100" role="alert"
                            style="display:none; font-size:.85rem;"></div>
                        <label class="dts-label" for="date_received">Date Received<span class="req">*</span></label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="far fa-calendar-alt"></i>
                                </span>
                            </div>
                            <input type="date" class="form-control float-right" id="date_received"
                                name="date_received" required>
                        </div>

                        <label class="dts-label" for="source">Source<span class="req">*</span></label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fa fa-flag"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control float-right" id="source" name="source"
                                placeholder="Type the source here" required>
                        </div>
                        <label class="dts-label" for="subject">Subject Matter<span class="req">*</span></label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fa fa-envelope"></i>
                                </span>
                            </div>
                            <textarea class="form-control float-right" id="subject" name="subject" rows="2"
                                placeholder="Type the subject here" required></textarea>
                        </div>

                        @php
                            $isSuperUser = auth()->user()->role === 'super_user';
                        @endphp

                        @if ($isSuperUser)
                            <!-- Select Remarks (Visible only to super_user) -->
                            <label class="dts-label" for="transRemarks">Remarks<span class="req">*</span></label>
                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-list-ul"></i></span>
                                </div>
                                <select class="form-control" id="transRemarks" name="trans_remarks" required>
                                    <option value="">Select Remarks</option>
                                    <option value="Appropriate Action">Appropriate Action</option>
                                    <option value="Comment &/or Recommendation">Comment &/or Recommendation</option>
                                    <option value="Information">Information</option>
                                    <option value="Endorsement">Endorsement</option>
                                    <option value="Edit/Correct">Edit/Correct</option>
                                    <option value="Review/Study">Review/Study</option>
                                    <option value="File">File</option>
                                    <option value="Draft Reply">Draft Reply</option>
                                </select>
                            </div>

                            <!-- Destination (Visible only to super_user) -->
                            <label class="dts-label" for="destination">Destination<span class="req">*</span></label>
                            <div class="input-group mb-2">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="fa fa-map-marker"></i></span>
                                </div>
                                <input type="text" class="form-control float-right" id="destination"
                                    name="r_destination" placeholder="Enter destination..." required>
                            </div>
                        @endif


                        <label class="dts-label" for="chooseDocuments">Documents (PDF)<span class="req">*</span></label>
                        <div class="input-group mb-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="chooseDocuments" name="document[]"
                                    accept="application/pdf,.pdf" multiple required>
                                <label class="custom-file-label" for="chooseDocuments">Choose document(s) (PDF, max 550 MB total)</label>
                            </div>
                        </div>
                        <label class="dts-label" for="received_name">Received By <small class="text-muted font-weight-normal">(name on the Received stamp)</small><span class="req">*</span></label>
                        <div class="input-group mb-2">
                            <div class="input-group-prepend">
                                <span class="input-group-text">
                                    <i class="fa fa-user"></i>
                                </span>
                            </div>
                            <input type="text" class="form-control float-right" id="received_name"
                                name="received_name" placeholder="Name on the Received stamp" required>
                        </div>
                        <!-- Upload File Stamp -->
                        {{-- <div class="input-group mb-3">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="uploadStamp" name="file_stamp"
                                    required>
                                <label class="custom-file-label" for="uploadStamp">Upload file stamp</label>
                            </div>
                        </div> --}}




                        <input type="hidden" id="route_status" name="route_status" value="1" required>
                        <div class="modal-footer col-sm-12">
                            <button type="submit" class="btn btn-primary" id="routingSlipSubmit">Submit</button>
                        </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // ✅ Warn right away when the control number was already created
    (function () {
        const input = document.getElementById('ctrl_no');
        const box = document.getElementById('ctrlNoWarning');
        const submit = document.getElementById('routingSlipSubmit');
        if (!input || !box) return;

        let timer = null;
        let lastValue = null;

        function show(message) {
            box.textContent = message || '';
            box.style.display = message ? 'block' : 'none';
            input.classList.toggle('is-invalid', !!message);
            if (submit) submit.disabled = !!message;
        }

        function check() {
            const value = input.value.trim();
            if (value === lastValue) return;
            lastValue = value;
            if (!value || Number(value) < 1) { show(''); return; }

            fetch("{{ route('routingSlip.checkCtrlNo') }}?ctrl_no=" + encodeURIComponent(value), {
                headers: { 'Accept': 'application/json' }
            })
                .then(r => r.ok ? r.json() : { exists: false })
                .then(d => { if (input.value.trim() === value) show(d.exists ? d.message : ''); })
                .catch(() => show(''));   // the server still checks on submit
        }

        input.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(check, 400); });
        input.addEventListener('blur', check);
    })();

    // Automatically update the label when files are selected
    document.querySelectorAll('.custom-file-input').forEach(function(input) {
        input.addEventListener('change', function(e) {
            const files = Array.from(e.target.files || []);
            const fileName = files.length
                ? (files.length === 1 ? files[0].name : files.length + ' files selected')
                : "Choose file";
            e.target.nextElementSibling.innerText = fileName;
        });
    });
</script>
