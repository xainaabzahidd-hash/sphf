@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4">

    <!-- Button to open modal -->
    <button id="openModal" class="btn btn-primary mb-4">Add Watercourse</button>

    <!-- Modal -->
    <div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded p-6 w-full max-w-4xl relative overflow-y-auto max-h-[90vh]">
            <h2 id="modalTitle" class="text-xl font-bold mb-4">Add Watercourse</h2>

            <form id="watercourseForm" enctype="multipart/form-data">

                <!-- Tabs -->
                <div class="tabs-wrapper mb-4">
                    <ul id="formTabs" class="flex space-x-2">
                        <li class="tab-item"><a href="#" data-step="step1" class="tab-link active">Identification</a></li>
                        <li class="tab-item"><a href="#" data-step="step2" class="tab-link">Profile-Info</a></li>
                        <li class="tab-item"><a href="#" data-step="step3" class="tab-link">Issuance of TS</a></li>
                        <li class="tab-item"><a href="#" data-step="step4" class="tab-link">Milestone Payments</a></li>
                        <li class="tab-item"><a href="#" data-step="step5" class="tab-link">Verified Data</a></li>
                    </ul>
                </div>

                <!-- Step 1: Identification -->
                <div id="step1" class="tab-content">
                    <div class="mb-2">
                        <label>Zone</label>
                        <select name="zone_id" id="zoneSelect" class="select2 w-full"></select>
                    </div>
                    <div class="mb-2">
                        <label>Division</label>
                        <select name="division_id" id="divisionSelect" class="select2 w-full"></select>
                    </div>
                    <div class="mb-2">
                        <label>District</label>
                        <select name="district_id" id="districtSelect" class="select2 w-full"></select>
                    </div>
                    <div class="mb-2">
                        <label>Tehsil</label>
                        <select name="tehsil_id" id="tehsilSelect" class="select2 w-full"></select>
                    </div>
                    <div class="mb-2">
                        <label>WC Category</label>
                        <select name="wc_category" class="select2 w-full">
                            <option value="">Select Category</option>
                            <option value="New Lining">New Lining</option>
                            <option value="Additional Lining">Additional Lining</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Type of Lining</label>
                        <select name="type_of_lining_id" class="select2 w-full"></select>
                    </div>
                    <div class="mb-2">
                        <label>Mix Lining Type</label>
                        <select name="mix_lining_type[]" multiple class="select2 w-full">
                            <option value="Cement">Cement</option>
                            <option value="Lining">Lining</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Scheme Name</label>
                        <input type="text" name="scheme_name" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>UC</label>
                        <input type="text" name="uc" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Village</label>
                        <input type="text" name="village" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Type of Irrigation</label>
                        <select name="type_of_irrigation_id" class="select2 w-full"></select>
                    </div>
                    <div class="mb-2">
                        <label>Financial Year</label>
                        <input type="text" name="financial_year" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Work Order Cancelled</label>
                        <select name="work_order_cancelled" class="w-full border rounded px-2 py-1">
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>Cancellation Reason</label>
                        <input type="text" name="cancellation_reason" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Remarks</label>
                        <input type="text" name="wc_remarks" class="w-full border rounded px-2 py-1">
                    </div>
                </div>

                <!-- Step 2: Profile-Info (WUA) -->
                <div id="step2" class="tab-content hidden">
                    <div class="mb-2">
                        <label>President Name</label>
                        <input type="text" name="president_name" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>President CNIC</label>
                        <input type="text" name="president_cnic" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Contact No</label>
                        <input type="text" name="contact_no" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Total Shareholders</label>
                        <input type="number" name="total_shareholders" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Male Members</label>
                        <input type="number" name="male_members" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Female Members</label>
                        <input type="number" name="female_members" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Total WC Association Members</label>
                        <input type="number" name="total_wc_association_members" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>GCA</label>
                        <input type="text" name="gca" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>CCA</label>
                        <input type="text" name="cca" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Total Length</label>
                        <input type="text" name="total_length" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Lining Length</label>
                        <input type="text" name="lining_length" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Design Discharge</label>
                        <input type="text" name="design_discharge" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Design Discharge LPS</label>
                        <input type="text" name="design_discharge_lps" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Picture</label>
                        <input type="file" name="picture" class="w-full border rounded px-2 py-1">
                    </div>
                </div>

                <!-- Step 3: Technical Sanction -->
                <div id="step3" class="tab-content hidden">
                    <div class="mb-2">
                        <label>TS Date</label>
                        <input type="date" name="ts_date" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Govt Share</label>
                        <input type="text" name="govt_share" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Community Share</label>
                        <input type="text" name="community_share" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Work Order Date</label>
                        <input type="date" name="work_order_date" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Status</label>
                        <input type="text" name="ts_status" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Remarks</label>
                        <input type="text" name="ts_remarks" class="w-full border rounded px-2 py-1">
                    </div>
                </div>

                <!-- Step 4: Milestone Payments -->
                <div id="step4" class="tab-content hidden">
                    <div class="mb-2">
                        <label>Payment Criteria</label>
                        <select name="payment_criteria" class="w-full border rounded px-2 py-1">
                            <option value="">Select Criteria</option>
                            <option value="Only First and Final Payment Released">Only First and Final</option>
                            <option value="All Milestone Payments Released">All Milestone Payments</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label>1st Bill Amount</label>
                        <input type="text" name="amount_1st_bill" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>1st Bill Date</label>
                        <input type="date" name="date_1st_bill" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>2nd Bill Amount</label>
                        <input type="text" name="amount_2nd_bill" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>2nd Bill Date</label>
                        <input type="date" name="date_2nd_bill" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Final Bill Amount</label>
                        <input type="text" name="amount_final_bill" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Final Bill Date</label>
                        <input type="date" name="date_final_bill" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Status</label>
                        <input type="text" name="mp_status" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Remarks</label>
                        <input type="text" name="mp_remarks" class="w-full border rounded px-2 py-1">
                    </div>
                </div>

                <!-- Step 5: Verified Data -->
                <div id="step5" class="tab-content hidden">
                    <div class="mb-2">
                        <label>Executed Lining Length</label>
                        <input type="text" name="executed_lining_length" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Additional CCA</label>
                        <input type="text" name="additional_cca" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Verified Govt Share</label>
                        <input type="text" name="verified_govt_share" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Verified Community Share</label>
                        <input type="text" name="verified_community_share" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Verified Total Amount</label>
                        <input type="text" name="verified_total_amount" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Completion Date</label>
                        <input type="date" name="completion_date" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Completion Year</label>
                        <input type="text" name="completion_year" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Water Saving Percentage</label>
                        <input type="text" name="water_saving_percentage" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Water Losses Before</label>
                        <input type="text" name="water_losses_before" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Water Losses After</label>
                        <input type="text" name="water_losses_after" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Completion Status</label>
                        <input type="text" name="vd_completion_status" class="w-full border rounded px-2 py-1">
                    </div>
                    <div class="mb-2">
                        <label>Remarks</label>
                        <input type="text" name="vd_remarks" class="w-full border rounded px-2 py-1">
                    </div>
                </div>

                <!-- Navigation Buttons -->
                <div class="flex justify-between mt-4">
                    <button type="button" id="prevBtn" class="btn btn-secondary">Previous</button>
                    <button type="button" id="nextBtn" class="btn btn-secondary">Next</button>
                    <button type="submit" id="saveBtn" class="btn btn-primary hidden">Save</button>
                    <button type="button" id="cancel" class="btn btn-red">Cancel</button>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/watercourse.js') }}"></script>
@endsection