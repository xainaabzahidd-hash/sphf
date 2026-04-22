<?php

namespace App\Http\Controllers;

use App\Models\IrrigationSource;
use App\Models\MilestonePayment;
use App\Models\TechnicalSanction;
use App\Models\TypeOfLining;
use App\Models\VerifiedData;
use Illuminate\Http\Request;
use App\Models\Watercourse;
use App\Models\WaterUserAssociation;
use App\Models\WcRevisedTs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class WatercourseController extends Controller
{

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // 'status' => 'required',
            'zone_id' => 'required',
            'division_id' => 'required',
            'district_id' => 'required',
            'tehsil_id' => 'required',
            'wc_category' => 'required',
            'type_of_lining_id' => 'required',
            'scheme_name' => 'required',
            'uc' => 'required',
            'village' => 'required',
            'type_of_irrigation_id' => 'required',
            'financial_year' => 'required',
            // 'work_order_cancelled' => 'required',

            // WUA
            'president_cnic' => 'required',
            'contact_no' => 'required',
            'total_shareholders' => 'required',
            'male_members' => 'required',
            'female_members' => 'required',

            // Technical 
            'community_share' => 'required',

            // Milestone payment
            'amount_1st_bill' => 'required',
            'date_1st_bill' => 'required',

            // verified data
            'completion_year' => 'required',

        ]);
        if ($request->work_order_cancelled === 'cancelled') {
            $rules['cancellation_reason'] = 'required';
        }

        if ($request->payment_criteria === 'Only First and Final Payment Released') {
            $rules['amount_final_bill'] = 'required';
        }
        if ($request->payment_criteria === 'All Milestone Payments Released') {
            $rules['amount_2nd_bill'] = 'required';
            $rules['amount_final_bill'] = 'required';
        }
        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
                'statusCode' => 422
            ]);
        }
        DB::beginTransaction();
        try {
            // 1) Create Watercourse
            $mixLiningType = null;
            $liningType = TypeOfLining::find($request->type_of_lining_id);
            if ($liningType && !empty($request->mix_lining_type) && strtolower($liningType->lining_type) === 'mix') {
                if (is_array($request->mix_lining_type)) {
                    $mixLiningType = implode(',', $request->mix_lining_type);
                } else {
                    $mixLiningType = $request->mix_lining_type;
                }
            }
            $watercourse = Watercourse::create([
                'status' => $request->wc_status,
                'zone_id' => (int) $request->zone_id,
                'division_id' => (int) $request->division_id,
                'district_id' => (int) $request->district_id,
                'tehsil_id' => (int) $request->tehsil_id,
                'wc_category' => $request->wc_category,
                'previous_scheme_name' => $request->wc_category == 'Additional Lining' ? $request->previous_scheme_name : null,
                'previous_lining_length' => $request->wc_category == 'Additional Lining' ? $request->previous_lining_length : null,
                'type_of_lining_id' => (int) $request->type_of_lining_id,
                'mix_lining_type' => $mixLiningType,
                'scheme_name' => $request->scheme_name,
                'uc' => $request->uc,
                'village' => $request->village,
                'type_of_irrigation_id' => (int) $request->type_of_irrigation_id,
                'financial_year' => $request->financial_year,
                'work_order_cancelled' => $request->work_order_cancelled == 1 ? 'cancelled' : 'pending',
                'cancellation_reason' => $request->work_order_cancelled == 1 ? $request->cancellation_reason : null,
                'remarks' => $request->wc_remarks,
                'source_key' => 'WC-' . Str::uuid()
            ]);
            if ($request->filled('irrigation_class')) {
                $data = [
                    'watercourse_id' => $watercourse->id,
                    'irrigation_class' => $request->irrigation_class
                ];

                if ($request->irrigation_class === 'Canal Command Area') {
                    $data['canal_type'] = $request->canal_type;
                    $data['canal'] = $request->canal ?? null;
                    $data['distri'] = $request->distri ?? null;
                    $data['branch'] = $request->branch ?? null;
                    $data['minor'] = $request->minor ?? null;
                } elseif ($request->irrigation_class === 'Non-Canal Command Area') {
                    $data['non_canal_source_type'] = $request->non_canal_source_type;

                    $sourceMap = [
                        'Tube Well' => 'tube_well_name',
                        'Nallah' => 'nallah_name',
                        'Stream' => 'stream_name',
                        'Spring' => 'spring_name',
                        'River' => 'river_name',
                        'Dug Well' => 'dug_well_name',
                        'Other Source' => 'other_source_name'
                    ];

                    $column = $sourceMap[$request->non_canal_source_type] ?? null;
                    if ($column) {
                        $data[$column] = $request->source_name ?? null;
                    }
                }

                IrrigationSource::create($data);
            }
            // Upload picture
            $picturePath = null;
            if ($request->hasFile('picture')) {
                $picturePath = $request->file('picture')->store('watercourse_pictures', 'public');
            }

            // 3) Create WUA
            $wua = WaterUserAssociation::create([
                'watercourse_id' => $watercourse->id,
                'reg_no' => $request->reg_no,
                'registration_date' => $request->registration_date,
                'coordinates' => $request->coordinates,
                'picture' => $picturePath,
                'president_name' => $request->president_name,
                'president_cnic' => $request->president_cnic,
                'contact_no' => $request->contact_no,
                'total_shareholders' => $request->total_shareholders,
                'male_members' => $request->male_members,
                'female_members' => $request->female_members,
                'total_wc_association_members' => $request->total_wc_association_members,
                'gca' => $request->gca,
                'cca' => $request->cca,
                'total_length' => $request->total_length,
                'lining_length' => $request->lining_length,
                'design_discharge' => $request->design_discharge,
                'design_discharge_lps' => $request->design_discharge_lps,
                'remarks' => $request->wua_remarks
            ]);

            // 4) Create Technical Sanction
            $ts = TechnicalSanction::create([
                'watercourse_id' => $watercourse->id,
                'wua_id' => $wua->id,
                'ts_date' => $request->ts_date,
                'govt_share' => $request->govt_share,
                'community_share' => $request->community_share,
                'work_order_date' => $request->work_order_date,
                'status' => $request->ts_status ?? "TS Pending",
                'remarks' => $request->ts_remarks
            ]);

            if ($request->filled('payment_criteria')) {
                $data = [
                    'watercourse_id'   => $watercourse->id,
                    'ts_id'            => $ts->id,
                    'payment_criteria' => $request->payment_criteria
                ];

                if ($request->payment_criteria === 'All Milestone Payments Released') {
                    $data['amount_1st_bill']  = $request->amount_1st_bill ?: null;
                    $data['date_1st_bill']    = $request->date_1st_bill ?: null;
                    $data['amount_2nd_bill']  = $request->amount_2nd_bill ?: null;
                    $data['date_2nd_bill']    = $request->date_2nd_bill ?: null;
                    $data['amount_3rd_bill']  = $request->amount_3rd_bill ?: null;
                    $data['date_3rd_bill']    = $request->date_3rd_bill ?: null;
                    $data['amount_4th_bill']  = $request->amount_4th_bill ?: null;
                    $data['date_4th_bill']    = $request->date_4th_bill ?: null;
                    $data['date_final_bill'] = $request->date_final_bill ?: null;
                }

                $data['amount_1st_bill']  = $request->amount_1st_bill ?: null;
                $data['date_1st_bill']    = $request->date_1st_bill ?: null;
                $data['amount_final_bill'] = $request->amount_final_bill ?: null;
                $data['status']  = $request->mp_status ?? 'Pending';
                $data['remarks'] = $request->mp_remarks ?: null;

                $mp = MilestonePayment::create($data);
            }


            VerifiedData::create([
                'watercourse_id' => $watercourse->id,
                'milestone_payment_id' => $mp->id,
                'executed_lining_length' => $request->executed_lining_length ?? NULL,
                'additional_cca' => $request->additional_cca ?? NULL,
                'verified_govt_share' => $request->verified_govt_share ?? NULL,
                'verified_community_share' => $request->verified_community_share ?? NULL,
                'verified_total_amount' => $request->verified_total_amount ?? NULL,
                'completion_date' => $request->completion_date ?? NULL,
                'completion_year' => $request->completion_year ?? NULL,
                'water_saving_percentage' => $request->water_saving_percentage ?? NULL,
                'water_losses_before' => $request->water_losses_before ?? NULL,
                'water_losses_after' => $request->water_losses_after ?? NULL,
                'completion_status' => $request->vd_completion_status ?? NULL,
                'remarks' => $request->vd_remarks ?? NULL,
            ]);


            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Watercourse created successfully',
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function list()
    {
        try {

            $watercourses = Watercourse::with([
                'zone',
                'division',
                'district',
                'tehsil',
                'liningType',
                'irrigationType',
                'irrigationSource',
                'wua',
                'technicalSanctions',
                'milestonePayments',
                'verifiedData'
            ])->paginate(500);

            return response()->json([
                'status' => true,
                'statusCode' => 200,
                'data' => [
                    'total' => $watercourses->total(),
                    'per_page' => $watercourses->perPage(),
                    'current_page' => $watercourses->currentPage(),
                    'last_page' => $watercourses->lastPage(),
                    'next_page_url' => $watercourses->nextPageUrl(),
                    'prev_page_url' => $watercourses->previousPageUrl(),
                    'waterCourses' => $watercourses->items(),
                ],
            ]);
        } catch (\Throwable $th) {

            return response()->json([
                'success' => false,
                'message' => 'Error while fetching the data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }


    public function getWatercourseById($id)
    {
        try {
            $watercourse = Watercourse::with([
                'zone',
                'division',
                'district',
                'tehsil',
                'liningType',
                'irrigationType',
                'irrigationSource',
                'wua',
                'technicalSanctions',
                'milestonePayments',
                'verifiedData'
            ])->find($id);

            if (!$watercourse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Watercourse not found',
                    'statusCode' => 404
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $watercourse,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error while fetching the watercourse',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function storeWC(Request $request)
    {
        try {
            // dd("here", $request->all());

            // $request->validate([
            //     'zone_id' => 'required',
            //     'division_id' => 'required',
            //     'district_id' => 'required',
            //     'tehsil_id' => 'required',
            //     'wc_category' => 'required',
            //     'type_of_lining_id' => 'required',
            //     'scheme_name' => 'required',
            //     'uc' => 'required',
            //     'village' => 'required',
            //     'type_of_irrigation_id' => 'required',
            //     'financial_year' => 'required',
            // ]);

            $mixLiningType = null;
            $liningType = TypeOfLining::find($request->type_of_lining_id);
            if ($liningType && !empty($request->mix_lining_type) && strtolower($liningType->lining_type) === 'mix') {
                if (is_array($request->mix_lining_type)) {
                    $mixLiningType = implode(',', $request->mix_lining_type);
                } else {
                    $mixLiningType = $request->mix_lining_type;
                }
            }
            // Determine if PVC Pipe is part of the lining

            $pvcPipeDia = null;
            if ($liningType) {
                if (strtolower($liningType->lining_type) === 'pvc pipe') {
                    // Case 1: Lining type is PVC Pipe
                    $pvcPipeDia = $request->pvc_pipe_dia;
                } elseif (strtolower($liningType->lining_type) === 'mix' && !empty($request->mix_lining_type)) {
                    // Case 2: Lining type is Mix, check if PVC Pipe is in mix array
                    $mixTypes = is_array($request->mix_lining_type) ? $request->mix_lining_type : explode(',', $request->mix_lining_type);
                    if (in_array('PVC Pipe', $mixTypes, true)) {
                        $pvcPipeDia = $request->pvc_pipe_dia;
                    }
                }
            }


            $watercourse = Watercourse::create([
                'zone_id' => (int) $request->zone_id,
                'division_id' => (int) $request->division_id,
                'district_id' => (int) $request->district_id,
                'tehsil_id' => (int) $request->tehsil_id,
                'wc_category' => $request->wc_category,
                'previous_scheme_name' => $request->wc_category == 'Additional Lining' ? $request->previous_scheme_name : null,
                'previous_lining_length' => $request->wc_category == 'Additional Lining' ? $request->previous_lining_length : null,
                'type_of_lining_id' => (int) $request->type_of_lining_id,
                'mix_lining_type' => $mixLiningType,
                'scheme_name' => $request->scheme_name,
                'uc' => $request->uc,
                'village' => $request->village,
                'type_of_irrigation_id' => (int) $request->type_of_irrigation_id,
                'financial_year' => $request->financial_year,
                'work_order_cancelled' => $request->work_order_cancelled == 1 ? 'cancelled' : 'pending',
                'cancellation_reason' => $request->work_order_cancelled == 1 ? $request->cancellation_reason : null,
                'remarks' => $request->wc_remarks,
                'source_key' => 'WC-' . Str::uuid(),
                'pvc_pipe_dia' => $pvcPipeDia,
                'status' => !empty($request->wc_status) ? $request->wc_status : 'TS Pending',

            ]);

            if ($request->filled('irrigation_class')) {
                $data = [
                    'watercourse_id' => (int) $watercourse->id,
                    'irrigation_class' => $request->irrigation_class
                ];

                if ($request->irrigation_class === 'Canal Command Area') {
                    $data['canal_type'] = $request->canal_type;
                    $data['canal'] = $request->canal ?? null;
                    $data['distri'] = $request->distri ?? null;
                    $data['branch'] = $request->branch ?? null;
                    $data['minor'] = $request->minor ?? null;
                } elseif ($request->irrigation_class === 'Non-Canal Command Area') {
                    $data['non_canal_source_type'] = $request->non_canal_source_type;

                    $sourceMap = [
                        'Tube Well' => 'tube_well_name',
                        'Nallah' => 'nallah_name',
                        'Stream' => 'stream_name',
                        'Spring' => 'spring_name',
                        'River' => 'river_name',
                        'Dug Well' => 'dug_well_name',
                        'Other Source' => 'other_source_name'
                    ];

                    $column = $sourceMap[$request->non_canal_source_type] ?? null;
                    if ($column) {
                        $data[$column] = $request->source_name ?? null;
                    }
                }

                IrrigationSource::create($data);
            }

            return response()->json([
                'success' => true,
                'watercourse_id' => $watercourse->id,
                'statusCode' => 200,
                'message' => 'watercourse added successfully'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function storeWUA(Request $request, $watercourseId)
    {

        try {
            $picturePath = null;
            if ($request->hasFile('picture')) {
                $picturePath = $request->file('picture')->store('watercourse_pictures', 'public');
            }

            // 3) Create WUA
            $wua = WaterUserAssociation::create([
                'watercourse_id' => (int) $watercourseId,
                'reg_no' => $request->reg_no,
                'registration_date' => $request->registration_date,
                'coordinates' => $request->coordinates,
                'picture' => $picturePath,
                'president_name' => $request->president_name,
                'president_cnic' => $request->president_cnic,
                'contact_no' => $request->contact_no,
                'total_shareholders' => $request->total_shareholders,
                'male_members' => $request->male_members,
                'female_members' => $request->female_members,
                'total_wc_association_members' => $request->total_wc_association_members,
                'gca' => $request->gca,
                'cca' => $request->cca,
                'total_length' => $request->total_length,
                'lining_length' => $request->lining_length,
                'design_discharge' => $request->design_discharge,
                'design_discharge_lps' => $request->design_discharge_lps,
                'remarks' => $request->wua_remarks
            ]);

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'wua added successfully',
                'wua_id' => $wua->id
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function storeTechnicalSanction(Request $request, $watercourseId)
    {
        try {
            $watercourse = Watercourse::find($watercourseId);
            $ts = TechnicalSanction::create([
                'watercourse_id' => (int) $watercourseId,
                'wua_id' => (int) $watercourse->wua->id,
                'ts_date' => $request->ts_date,
                'govt_share' => $request->govt_share,
                'community_share' => $request->community_share,
                'work_order_date' => $request->work_order_date,
                'status' => $request->ts_status ?? "TS Pending",
                'remarks' => $request->ts_remarks
            ]);

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'technical sanction added successfully',
                'ts_id' => $ts->id
            ]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function storeMilestonePayment(Request $request, $watercourseId)
    {
        try {
            $ts = TechnicalSanction::where('watercourse_id', $watercourseId)->first();

            if ($request->filled('payment_criteria')) {
                $data = [
                    'watercourse_id'   => (int) $watercourseId,
                    'ts_id'            => (int) $ts->id,
                    'payment_criteria' => $request->payment_criteria
                ];

                if ($request->payment_criteria === 'All Milestone Payments Released') {
                    $data['amount_1st_bill']  = $request->amount_1st_bill ?: null;
                    $data['date_1st_bill']    = $request->date_1st_bill ?: null;
                    $data['amount_2nd_bill']  = $request->amount_2nd_bill ?: null;
                    $data['date_2nd_bill']    = $request->date_2nd_bill ?: null;
                    $data['amount_3rd_bill']  = $request->amount_3rd_bill ?: null;
                    $data['date_3rd_bill']    = $request->date_3rd_bill ?: null;
                    $data['amount_4th_bill']  = $request->amount_4th_bill ?: null;
                    $data['date_4th_bill']    = $request->date_4th_bill ?: null;
                    $data['date_final_bill'] = $request->date_final_bill ?: null;
                }

                $data['amount_1st_bill']  = $request->amount_1st_bill ?: null;
                $data['date_1st_bill']    = $request->date_1st_bill ?: null;
                $data['amount_final_bill'] = $request->amount_final_bill ?: null;
                $data['status']  = $request->mp_status ?? 'Pending';
                $data['remarks'] = $request->mp_remarks ?: null;

                $mp = MilestonePayment::create($data);

                if ($request->is_revised_ts == 1) {
                    WcRevisedTs::create(
                        [
                            'wc_id' => (int) $watercourseId,
                            'ts_id' => (int) $ts->id,
                            'mp_id' => $mp->id,
                            'revised_issuance_date' => $request->revised_issuance_date,
                            'revised_total_amount' => $request->revised_total_amount,
                            'revised_govt_share' => $request->revised_govt_share,
                            'revised_community_share' => $request->revised_community_share,
                            'work_order_date' => $ts->work_order_date,
                            'comments' => $request->wc_ts_comments ?? null,
                            'completion_status' => ($ts->completion_status === 'Completed' || $ts->completion_status === 'Work Completed')
                                ? 'Completed'
                                : 'Pending',
                        ]
                    );
                }
            }

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'milestone added successfully',
                'milestone_payment_id' => $mp->id
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'statusCode' => 500,
                'message' => 'Something went wrong',
                'error' => $th->getMessage()
            ]);
        }
    }

    public function storeVerifiedData(Request $request, $watercourseId)
    {

        try {
            // $request->validate([
            //     'completion_year' => 'required'
            // ]);
            // $mp = MilestonePayment::where('watercourse_id', $watercourseId)->first();
            // 'milestone_payment_id' => (int) $mp->id,

            VerifiedData::create([
                'watercourse_id' => (int) $watercourseId,
                'milestone_payment_id' => (int) $request->mp_id,
                'executed_lining_length' => $request->executed_lining_length ?? NULL,
                'additional_cca' => $request->additional_cca ?? NULL,
                'verified_govt_share' => $request->verified_govt_share ?? NULL,
                'verified_community_share' => $request->verified_community_share ?? NULL,
                'verified_total_amount' => $request->verified_total_amount ?? NULL,
                'completion_date' => $request->completion_date ?? NULL,
                'completion_year' => $request->completion_year ?? NULL,
                'water_saving_percentage' => $request->water_saving_percentage ?? NULL,
                'water_losses_before' => $request->water_losses_before ?? NULL,
                'water_losses_after' => $request->water_losses_after ?? NULL,
                'completion_status' => $request->vd_completion_status ?? NULL,
                'remarks' => $request->vd_remarks ?? NULL,
            ]);

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'verified added successfully'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'statusCode' => 500,
                'message' => 'Something went wrong',
                'error' => $th->getMessage()
            ]);
        }
    }



    public function updateWC(Request $request, $watercourseId)
    {
        try {
            $watercourse = Watercourse::findOrFail($watercourseId);

            if (!$watercourse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not Found',
                    'statusCode' => 404
                ]);
            }
            $mixLiningType = $watercourse->mix_lining_type;
            $liningType = TypeOfLining::find($request->type_of_lining_id ?? $watercourse->type_of_lining_id);

            if ($liningType && !empty($request->mix_lining_type) && strtolower($liningType->lining_type) === 'mix') {
                $mixLiningType = is_array($request->mix_lining_type) ? implode(',', $request->mix_lining_type) : $request->mix_lining_type;
            }


            $pvcPipeDia = null;
            if ($liningType) {
                if (strtolower($liningType->lining_type) === 'pvc pipe') {
                    // Case 1: Lining type is PVC Pipe
                    $pvcPipeDia = $request->pvc_pipe_dia;
                } elseif (strtolower($liningType->lining_type) === 'mix' && !empty($request->mix_lining_type)) {
                    // Case 2: Lining type is Mix, check if PVC Pipe is in mix array
                    $mixTypes = is_array($request->mix_lining_type) ? $request->mix_lining_type : explode(',', $request->mix_lining_type);
                    if (in_array('PVC Pipe', $mixTypes, true)) {
                        $pvcPipeDia = $request->pvc_pipe_dia;
                    }
                }
            }


            $watercourse->update([
                'zone_id' => (int) $request->zone_id,
                'division_id' => (int)  $request->division_id,
                'district_id' => (int) $request->district_id,
                'tehsil_id' => (int) $request->tehsil_id,
                'wc_category' => $request->wc_category ?? $watercourse->wc_category,
                'previous_scheme_name' => $request->wc_category == 'Additional Lining' ? $request->previous_scheme_name : $watercourse->previous_scheme_name,
                'previous_lining_length' => $request->wc_category == 'Additional Lining' ? $request->previous_lining_length : $watercourse->previous_lining_length,
                'type_of_lining_id' => (int) $request->type_of_lining_id,
                'mix_lining_type' => $mixLiningType,
                'scheme_name' => $request->scheme_name ?? $watercourse->scheme_name,
                'uc' => $request->uc ?? $watercourse->uc,
                'village' => $request->village ?? $watercourse->village,
                'type_of_irrigation_id' => (int) $request->type_of_irrigation_id,
                'financial_year' => $request->financial_year ?? $watercourse->financial_year,
                'work_order_cancelled' => $request->work_order_cancelled == 1 ? 'cancelled' : $watercourse->work_order_cancelled,
                'cancellation_reason' => $request->work_order_cancelled == 1 ? $request->cancellation_reason : $watercourse->cancellation_reason,
                'remarks' => $request->wc_remarks ?? $watercourse->remarks,
                'pvc_pipe_dia' => $pvcPipeDia,
                'status' => !empty($request->wc_status) ? $request->wc_status : $watercourse->status,
            ]);

            return response()->json([
                'success' => true,
                'watercourse_id' => $watercourse->id,
                'statusCode' => 200,
                'message' => 'Watercourse updated successfully'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating watercourse',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }


    public function updateWUA(Request $request, $watercourseId, $wuaId)
    {
        try {
            $wua = WaterUserAssociation::where('watercourse_id', (int) $watercourseId)
                ->where('id', (int) $wuaId)
                ->firstOrFail();

            if (!$wua) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not Found',
                    'statusCode' => 404
                ]);
            }
            if ($request->hasFile('picture')) {
                $wua->picture = $request->file('picture')->store('watercourse_pictures', 'public');
            }

            $wua->update([
                'reg_no' => $request->reg_no ?? $wua->reg_no,
                'registration_date' => $request->registration_date ?? $wua->registration_date,
                'coordinates' => $request->coordinates ?? $wua->coordinates,
                'president_name' => $request->president_name ?? $wua->president_name,
                'president_cnic' => $request->president_cnic ?? $wua->president_cnic,
                'contact_no' => $request->contact_no ?? $wua->contact_no,
                'total_shareholders' => $request->total_shareholders ?? $wua->total_shareholders,
                'male_members' => $request->male_members ?? $wua->male_members,
                'female_members' => $request->female_members ?? $wua->female_members,
                'total_wc_association_members' => $request->total_wc_association_members ?? $wua->total_wc_association_members,
                'gca' => $request->gca ?? $wua->gca,
                'cca' => $request->cca ?? $wua->cca,
                'total_length' => $request->total_length ?? $wua->total_length,
                'lining_length' => $request->lining_length ?? $wua->lining_length,
                'design_discharge' => $request->design_discharge ?? $wua->design_discharge,
                'design_discharge_lps' => $request->design_discharge_lps ?? $wua->design_discharge_lps,
                'remarks' => $request->wua_remarks ?? $wua->remarks
            ]);

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'WUA updated successfully',
                'wua_id' => $wua->id
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating WUA',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateTechnicalSanction(Request $request, $watercourseId, $tsId)
    {
        try {
            $ts = TechnicalSanction::where('watercourse_id', (int) $watercourseId)
                ->where('id', (int) $tsId)
                ->firstOrFail();

            if (!$ts) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not Found',
                    'statusCode' => 404
                ]);
            }

            $ts->update([
                'ts_date' => $request->ts_date ?? $ts->ts_date,
                'govt_share' => $request->govt_share ?? $ts->govt_share,
                'community_share' => $request->community_share ?? $ts->community_share,
                'work_order_date' => $request->work_order_date ?? $ts->work_order_date,
                'status' => $request->ts_status ?? $ts->status,
                'remarks' => $request->ts_remarks ?? $ts->remarks,
            ]);

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'Technical sanction updated successfully',
                'ts_id' => $ts->id
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating technical sanction',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateMilestonePayment(Request $request, $watercourseId, $mpId)
    {
        try {
            $mp = MilestonePayment::where('watercourse_id', (int) $watercourseId)
                ->where('id', (int) $mpId)
                ->firstOrFail();
            $ts = TechnicalSanction::where('watercourse_id', $watercourseId)->first();

            if (!$mp) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not Found',
                    'statusCode' => 404
                ]);
            }

            $mp->update([
                'payment_criteria' => $request->payment_criteria ?? $mp->payment_criteria,
                'amount_1st_bill' => $request->amount_1st_bill ?? $mp->amount_1st_bill,
                'date_1st_bill' => $request->date_1st_bill ?? $mp->date_1st_bill,
                'amount_2nd_bill' => $request->amount_2nd_bill ?? $mp->amount_2nd_bill,
                'date_2nd_bill' => $request->date_2nd_bill ?? $mp->date_2nd_bill,
                'amount_3rd_bill' => $request->amount_3rd_bill ?? $mp->amount_3rd_bill,
                'date_3rd_bill' => $request->date_3rd_bill ?? $mp->date_3rd_bill,
                'amount_4th_bill' => $request->amount_4th_bill ?? $mp->amount_4th_bill,
                'date_4th_bill' => $request->date_4th_bill ?? $mp->date_4th_bill,
                'amount_final_bill' => $request->amount_final_bill ?? $mp->amount_final_bill,
                'date_final_bill' => $request->date_final_bill ?? $mp->date_final_bill,
                'status' => $request->mp_status ?? $mp->status,
                'remarks' => $request->mp_remarks ?? $mp->remarks
            ]);

            if ($request->is_revised_ts  == 1) {
                WcRevisedTs::where('mp_id', $mp->id)->update([
                    'wc_id' => (int) $watercourseId,
                    'ts_id' => (int) $ts->id,
                    'revised_issuance_date' => $request->revised_issuance_date,
                    'revised_total_amount' => $request->revised_total_amount,
                    'revised_govt_share' => $request->revised_govt_share,
                    'revised_community_share' => $request->revised_community_share,
                    'work_order_date' => $ts->work_order_date,
                    'comments' => $ts->wst_ts_comments ?? null,
                    'completion_status' => $ts->wst_ts_completion_status == "Completed" ? "Completed" : 'Pending'
                ]);
            }

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'Milestone payment updated successfully',
                'milestone_payment_id' => $mp->id
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating milestone payment',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateVerifiedData(Request $request, $watercourseId, $vdId)
    {
        try {
            $vd = VerifiedData::where('watercourse_id', (int) $watercourseId)
                ->where('id', (int) $vdId)
                ->firstOrFail();

            if (!$vd) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not Found',
                    'statusCode' => 404
                ]);
            }
            $vd->update([
                'executed_lining_length' => $request->executed_lining_length ?? $vd->executed_lining_length,
                'additional_cca' => $request->additional_cca ?? $vd->additional_cca,
                'verified_govt_share' => $request->verified_govt_share ?? $vd->verified_govt_share,
                'verified_community_share' => $request->verified_community_share ?? $vd->verified_community_share,
                'verified_total_amount' => $request->verified_total_amount ?? $vd->verified_total_amount,
                'completion_date' => $request->completion_date ?? $vd->completion_date,
                'completion_year' => $request->completion_year ?? $vd->completion_year,
                'water_saving_percentage' => $request->water_saving_percentage ?? $vd->water_saving_percentage,
                'water_losses_before' => $request->water_losses_before ?? $vd->water_losses_before,
                'water_losses_after' => $request->water_losses_after ?? $vd->water_losses_after,
                'completion_status' => $request->vd_completion_status ?? $vd->completion_status,
                'remarks' => $request->vd_remarks ?? $vd->remarks
            ]);

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'Verified data updated successfully'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating verified data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }


    public function deleteWatercourse($watercourseId)
    {
        try {
            DB::transaction(function () use ($watercourseId) {
                // Find watercourse
                $wc = Watercourse::with(['wua', 'irrigationSource', 'technicalSanctions.milestonePayments', 'verifiedData'])->findOrFail((int) $watercourseId);

                // Delete WUA
                if ($wc->wua) {
                    $wc->wua->delete();
                }

                // Delete Irrigation Source
                if ($wc->irrigationSource) {
                    $wc->irrigationSource->delete();
                }

                // Delete Technical Sanctions & their Milestone Payments
                foreach ($wc->technicalSanctions as $ts) {
                    $ts->milestonePayments()->delete(); // delete all related milestone payments
                    $ts->delete();
                }

                // Delete Verified Data
                $wc->verifiedData()->delete();

                // Finally, delete watercourse
                $wc->delete();
            });

            return response()->json([
                'success' => true,
                'message' => 'Watercourse and all related data deleted successfully'
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting Watercourse',
                'error' => $th->getMessage()
            ], 500);
        }
    }



    public function updateStatus(Request $request, $watercourse_id)
    {
        // accept multiple possible keys
        $status = $request->wc_status
            ?? $request->status
            ?? $request->input('wc_status')
            ?? $request->input('status');

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status not provided'
            ], 422);
        }

        $wc = Watercourse::find((int)$watercourse_id);

        if (!$wc) {
            return response()->json([
                'success' => false,
                'message' => 'Watercourse not found'
            ], 404);
        }

        if ($wc->status === $status) {
            return response()->json([
                'success' => true,
                'message' => 'Status already set',
                'status' => $status
            ]);
        }

        $wc->update(['status' => $status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status' => $status
        ]);
    }

    public function destroy($id)
    {
        try {
            $watercourse = Watercourse::find($id);

            if (!$watercourse) {
                return response()->json([
                    'success' => false,
                    'message' => 'Watercourse not found',
                    'statusCode' => 404
                ]);
            }

            DB::beginTransaction();

            // Delete related irrigation sources
            IrrigationSource::where('watercourse_id', $id)->delete();

            // Delete related milestone payments
            MilestonePayment::where('watercourse_id', $id)->delete();

            // Delete related verified data
            VerifiedData::where('watercourse_id', $id)->delete();

            // Delete related technical sanctions
            TechnicalSanction::where('watercourse_id', $id)->delete();

            // Delete related WUA (including picture if exists)
            $wua = WaterUserAssociation::where('watercourse_id', $id)->first();
            // if ($wua && $wua->picture && \Storage::disk('public')->exists($wua->picture)) {
            //     \Storage::disk('public')->delete($wua->picture);
            // }
            WaterUserAssociation::where('watercourse_id', $id)->delete();

            // Delete the watercourse itself
            $watercourse->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Watercourse deleted successfully',
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting watercourse',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }
}
