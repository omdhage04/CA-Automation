<div class="row g-3">
    <div class="col-md-6">
        <label for="name" class="form-label small fw-semibold">Company Name <span class="text-danger">*</span></label>
        <input type="text" id="name" name="name" value="{{ old('name', $company->name ?? '') }}"
               class="form-control @error('name') is-invalid @enderror" placeholder="e.g., Apex Industrial Solutions" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="legal_business_name" class="form-label small fw-semibold">Legal Business Name</label>
        <input type="text" id="legal_business_name" name="legal_business_name"
               value="{{ old('legal_business_name', $company->legal_business_name ?? '') }}"
               class="form-control @error('legal_business_name') is-invalid @enderror"
               placeholder="e.g., Apex Industrial Solutions Pvt. Ltd.">
        @error('legal_business_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="gstin" class="form-label small fw-semibold">GSTIN</label>
        <input type="text" id="gstin" name="gstin" maxlength="15"
               value="{{ old('gstin', $company->gstin ?? '') }}"
               class="form-control text-uppercase @error('gstin') is-invalid @enderror"
               placeholder="27AABCU9603R1ZM">
        @error('gstin')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="pan" class="form-label small fw-semibold">PAN</label>
        <input type="text" id="pan" name="pan" maxlength="10"
               value="{{ old('pan', $company->pan ?? '') }}"
               class="form-control text-uppercase @error('pan') is-invalid @enderror"
               placeholder="AABCU9603R">
        @error('pan')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="address" class="form-label small fw-semibold">Registered Address</label>
        <textarea id="address" name="address" rows="2"
                  class="form-control @error('address') is-invalid @enderror"
                  placeholder="Street, suite, city, postal code">{{ old('address', $company->address ?? '') }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="state" class="form-label small fw-semibold">State</label>
        <input type="text" id="state" name="state" value="{{ old('state', $company->state ?? '') }}"
               class="form-control @error('state') is-invalid @enderror" placeholder="Maharashtra">
        @error('state')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="country" class="form-label small fw-semibold">Country <span class="text-danger">*</span></label>
        <input type="text" id="country" name="country" value="{{ old('country', $company->country ?? 'India') }}"
               class="form-control @error('country') is-invalid @enderror" required>
        @error('country')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label for="financial_year" class="form-label small fw-semibold">Financial Year <span class="text-danger">*</span></label>
        <input type="text" id="financial_year" name="financial_year"
               value="{{ old('financial_year', $company->financial_year ?? '2026-2027') }}"
               class="form-control @error('financial_year') is-invalid @enderror" placeholder="2026-2027" required>
        @error('financial_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label for="currency" class="form-label small fw-semibold">Currency <span class="text-danger">*</span></label>
        <input type="text" id="currency" name="currency" maxlength="3"
               value="{{ old('currency', $company->currency ?? 'INR') }}"
               class="form-control text-uppercase @error('currency') is-invalid @enderror" required>
        @error('currency')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="contact_email" class="form-label small fw-semibold">Contact Email</label>
        <input type="email" id="contact_email" name="contact_email"
               value="{{ old('contact_email', $company->contact_email ?? '') }}"
               class="form-control @error('contact_email') is-invalid @enderror" placeholder="accounts@company.com">
        @error('contact_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="contact_number" class="form-label small fw-semibold">Contact Number</label>
        <input type="text" id="contact_number" name="contact_number"
               value="{{ old('contact_number', $company->contact_number ?? '') }}"
               class="form-control @error('contact_number') is-invalid @enderror" placeholder="+91 22 4000 1234">
        @error('contact_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
