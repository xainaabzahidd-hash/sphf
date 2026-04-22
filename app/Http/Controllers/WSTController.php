<?php

namespace App\Http\Controllers;

use App\Models\TypeOfLining;
use App\Models\WstBase;
use App\Models\WstIrrigationSource;
use App\Models\WstIssuanceTs;
use App\Models\WstMilestonePayment;
use App\Models\WstRevisedTs;
use App\Models\WstUserAssociation;
use App\Models\WstVerifiedData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WSTController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {
            // 1) Create WST
            // $mixLiningType = null;
            // $liningType = TypeOfLining::find($request->lining_type_id);
            // if ($liningType && strtolower($liningType->lining_type) === 'mix') {
            //     $mixLiningType = $request->mix_lining_type;
            // }
            $mixLiningType = null;
            $liningType = TypeOfLining::find($request->lining_type_id);
            if ($liningType && !empty($request->mix_lining_type) && strtolower($liningType->lining_type) === 'mix') {
                if (is_array($request->mix_lining_type)) {
                    $mixLiningType = implode(',', $request->mix_lining_type);
                } else {
                    $mixLiningType = $request->mix_lining_type;
                }
            }
            $WSTbase = WstBase::create([
                // 'status' => $request->status,
                'zone_id' => (int) $request->zone_id,
                'division_id' => (int) $request->division_id,
                'district_id' => (int) $request->district_id,
                'tehsil_id' => (int)$request->tehsil_id,
                'wst_name' => $request->wst_name,
                'uc' => $request->uc,
                'village' => $request->village,
                'type_of_structure' => $request->type_of_structure,
                'lining_type_id' => (int) $request->lining_type_id,
                'mix_lining_type' => $mixLiningType,
                'irrigation_type_id' =>  (int) $request->irrigation_type_id,
                'previous_scheme_name' => $request->previous_scheme_name,
                'previous_lining_length' => $request->previous_lining_length,
                'previous_type_of_lining' => $request->previous_type_of_lining,
                'previous_type_of_irrigation' => $request->previous_type_of_irrigation,
                'non_canal_source' => $request->non_canal_source,
                'other_src' => $request->non_canal_source  == "Other Source"  ? $request->other_src : "",
                'financial_year' => $request->financial_year,
                'status' => $request->wst_status,
                'comments' => $request->wst_comments,
                'source_key' => 'WST-' . Str::uuid()
            ]);

            if ($request->filled('irrigation_class')) {
                $data = [
                    'wst_id' => $WSTbase->id,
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
                        'Nallah'    => 'nallah_name',
                        'Stream'    => 'stream_name',
                        'Spring'    => 'spring_name',
                        'River'     => 'river_name',
                        'Dug Well'  => 'dug_well_name',
                        'Other Source' => 'other_source_name'
                    ];

                    $column = $sourceMap[$request->non_canal_source_type] ?? null;
                    if ($column) {
                        $data[$column] = $request->source_name ?? null;
                    }
                }

                WstIrrigationSource::create($data);
            }
            // Upload picture
            $picturePath = null;
            if ($request->hasFile('picture')) {
                $picturePath = $request->file('picture')->store('wst_pictures', 'public');
            }

            // 3) Create WUA
            $wua = WstUserAssociation::create([
                'wst_id' => $WSTbase->id,
                'reg_no' => $request->reg_no,
                'registration_date' => $request->registration_date,
                'coordinates' => $request->coordinates,
                'picture' => $picturePath,
                'president_name' => $request->president_name,
                'cnic' => $request->cnic,
                'contact' => $request->contact,
                'total_shareholders' => $request->total_shareholders,
                'male_member' => $request->male_member,
                'female_member' => $request->female_member,
                'total_members' => $request->total_members,
                'gca' => $request->gca,
                'cca' => $request->cca,
                'wst_length' => $request->wst_length,

                'wst_width' => $request->wst_width,
                'wst_depth' => $request->wst_depth,
                'storage_capacity_m3' => $request->storage_capacity_m3,
                'storage_capacity_gallon' => $request->storage_capacity_gallon,
                'design_discharge_cusec' => $request->design_discharge_cusec,
                'design_discharge_lps' => $request->design_discharge_lps,
                'comments' => $request->wst_ua_comments,
                'status' => $request->wst_ua_status,


            ]);

            // 4) Create Technical Sanction
            $ts = WstIssuanceTs::create([
                'wst_id' => $WSTbase->id,
                'wua_id' => $wua->id,
                'issuance_date' => $request->issuance_date,
                'govt_share' => $request->govt_share,
                'community_share' => $request->community_share,
                'work_order_date' => $request->work_order_date,
                'comments' => $request->wst_ts_comments ?? null,
                'completion_status' => $request->wst_ts_completion_status ?? 'TS Pending',
                'revised_ts' => $request->revised_ts ?? ''
            ]);

            if ($request->filled('payment_criteria')) {
                $data = [
                    'wst_id'   => $WSTbase->id,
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
                $data['status']  = $request->wst_mp_status ?? 'Pending';
                $data['comments'] = $request->wst_mp_remarks ?: null;

                $mp = WstMilestonePayment::create($data);
            }


            WstVerifiedData::create([
                'wst_id' => $WSTbase->id,
                'milestone_payment_id' => $mp->id,
                'executed_length' => $request->executed_length ?? NULL,
                'executed_width' => $request->executed_width ?? NULL,
                'executed_depth' => $request->executed_depth ?? NULL,
                'after_picture' => $request->after_picture ?? NULL,
                'additional_cca' => $request->additional_cca ?? NULL,
                'verified_govt_share' => $request->verified_govt_share ?? NULL,
                'verified_community_share' => $request->verified_community_share ?? NULL,
                'verified_total_amount' => $request->verified_total_amount ?? NULL,
                'completion_date' => $request->completion_date ?? NULL,
                'completion_year' => $request->completion_year ?? NULL,
                'water_saving_percentage' => $request->water_saving_percentage ?? NULL,
                'water_losses_before' => $request->water_losses_before ?? NULL,
                'water_losses_after' => $request->water_losses_after ?? NULL,
                'completion_status' => $request->wst_vd_completion_status ?? "Pending",
                'remarks' => $request->wst_vd_remarks ?? NULL,
            ]);


            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'WST created successfully',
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
            $wst = WstBase::with([
                'zone',
                'division',
                'district',
                'tehsil',
                'liningType',
                'irrigationType',
                'wua',
                'technicalSanctions',
                'milestonePayments',
                'verifiedData'
            ])->paginate(200);;

            return response()->json([
                'status' => true,
                // 'data' => $wst,
                'statusCode' => 200,
                'data' => [
                    'total' => $wst->total(),
                    'per_page' => $wst->perPage(),
                    'current_page' => $wst->currentPage(),
                    'last_page' => $wst->lastPage(),
                    'next_page_url' => $wst->nextPageUrl(),
                    'prev_page_url' => $wst->previousPageUrl(),
                    'wst' => $wst->items(),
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

    public function getWSTById($id)
    {
        try {
            $wst = WstBase::with([
                'zone',
                'division',
                'district',
                'tehsil',
                'liningType',
                'irrigationType',
                'wua',
                'technicalSanctions',
                'milestonePayments',
                'verifiedData'
            ])->find($id);

            if (!$wst) {
                return response()->json([
                    'success' => false,
                    'message' => 'WST not found',
                    'statusCode' => 404
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $wst,
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error while fetching the wst',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    // separate apis

    public function storeWST(Request $request)
    {
        try {
            $mixLiningType = null;
            $liningType = TypeOfLining::find($request->lining_type_id);
            if ($liningType && !empty($request->mix_lining_type) && strtolower($liningType->lining_type) === 'mix') {
                $mixLiningType = is_array($request->mix_lining_type)
                    ? implode(',', $request->mix_lining_type)
                    : $request->mix_lining_type;
            }

            $WSTbase = WstBase::create([
                'zone_id' => (int) $request->zone_id,
                'division_id' => (int) $request->division_id,
                'district_id' => (int) $request->district_id,
                'tehsil_id' => (int) $request->tehsil_id,
                'wst_name' => $request->wst_name,
                'uc' => $request->uc,
                'village' => $request->village,
                'type_of_structure' => $request->type_of_structure,
                'lining_type_id' => (int) $request->lining_type_id,
                'mix_lining_type' => $mixLiningType,
                'irrigation_type_id' =>  (int) $request->irrigation_type_id,
                'previous_scheme_name' => $request->previous_scheme_name,
                'previous_lining_length' => $request->previous_lining_length,
                'previous_type_of_lining' => $request->previous_type_of_lining,
                'previous_type_of_irrigation' => $request->previous_type_of_irrigation,
                'non_canal_source' => $request->non_canal_source,
                'other_src' => $request->non_canal_source === "Other Source" ? $request->other_src : "",
                'financial_year' => $request->financial_year,
                'status' => $request->wst_status,
                'comments' => $request->wst_comments,
                'source_key' => 'WST-' . Str::uuid()
            ]);

            if ($request->filled('irrigation_class')) {
                $data = [
                    'wst_id' => $WSTbase->id,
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
                        'Nallah'    => 'nallah_name',
                        'Stream'    => 'stream_name',
                        'Spring'    => 'spring_name',
                        'River'     => 'river_name',
                        'Dug Well'  => 'dug_well_name',
                        'Other Source' => 'other_source_name'
                    ];

                    $column = $sourceMap[$request->non_canal_source_type] ?? null;
                    if ($column) {
                        $data[$column] = $request->source_name ?? null;
                    }
                }

                WstIrrigationSource::create($data);
            }

            return response()->json(['success' => true, 'wst_id' => $WSTbase->id]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function storeWUA(Request $request, $wst_id)
    {
        try {
            // dd($request->all());
            $picturePath = $request->hasFile('picture') ? $request->file('picture')->store('wst_pictures', 'public') : null;

            $wua = WstUserAssociation::create([
                'wst_id' => (int) $wst_id,
                'reg_no' => $request->reg_no,
                'registration_date' => $request->registration_date,
                'coordinates' => $request->coordinates,
                'picture' => $picturePath,
                'president_name' => $request->president_name,
                'cnic' => $request->cnic,
                'contact' => $request->contact,
                'total_shareholders' => $request->total_shareholders,
                'male_member' => $request->male_member,
                'female_member' => $request->female_member,
                'total_members' => $request->total_members,
                'gca' => $request->gca,
                'cca' => $request->cca,
                'wst_length' => $request->wst_length,
                'wst_width' => $request->wst_width,
                'wst_depth' => $request->wst_depth,
                'storage_capacity_m3' => $request->storage_capacity_m3,
                'storage_capacity_gallon' => $request->storage_capacity_gallon,
                'design_discharge_cusec' => $request->design_discharge_cusec,
                'design_discharge_lps' => $request->design_discharge_lps,
                'comments' => $request->wst_ua_comments,
                'status' => $request->wst_ua_status,
            ]);

            return response()->json(['success' => true, 'statusCode' => 200, 'wua_id' => $wua->id]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function storeTechnicalSanction(Request $request, $wst_id)
    {
        try {
            $wst = WstBase::find((int) $wst_id);
            $wua = $wst->wua;
            $ts = WstIssuanceTs::create([
                'wst_id' => (int) $wst_id,
                'wua_id' => (int) $wua->id,
                'issuance_date' => $request->issuance_date,
                'govt_share' => $request->govt_share,
                'community_share' => $request->community_share,
                'work_order_date' => $request->work_order_date,
                'comments' => $request->wst_ts_comments ?? null,
                'completion_status' => $request->wst_ts_completion_status ?? 'TS Pending',
                'revised_ts' => $request->revised_ts ?? ''
            ]);

            return response()->json(['success' => true, 'statusCode' => 200, 'ts_id' => $ts->id]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function storeMilestonePayment(Request $request, $wst_id)
    {
        try {
            $ts = WstIssuanceTs::where('wst_id', (int) $wst_id)->first();
            if ($request->filled('payment_criteria')) {
                $data = [
                    'wst_id'   => (int) $wst_id,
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
                $data['status']  = $request->wst_mp_status ?? 'Pending';
                $data['comments'] = $request->wst_mp_remarks ?: null;

                $mp = WstMilestonePayment::create($data);

                // dd($mp);
                if ($request->is_revised_ts  == 1) {
                    $revised_ts = WstRevisedTs::create([
                        'wst_id' => (int) $wst_id,
                        'ts_id' => (int) $ts->id,
                        'mp_id' => (int) $mp->id,
                        'revised_issuance_date' => $request->revised_issuance_date,
                        'revised_total_amount' => $request->revised_total_amount,
                        'revised_govt_share' => $request->revised_govt_share,
                        'revised_community_share' => $request->revised_community_share,
                        'work_order_date' => $ts->work_order_date,
                        'comments' => $ts->wst_ts_comments ?? null,
                        'completion_status' => $ts->wst_ts_completion_status ?? 'Pending',
                    ]);
                }
            }

            return response()->json(['success' => true, 'statusCode' => 200, 'milestone_payment_id' => $mp->id]);
        } catch (\Throwable $th) {
            return response()->json([
                'success' => false,
                'message' => 'Error saving data',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function storeVerifiedData(Request $request, $wst_id)
    {
        try {
            $mp = WstMilestonePayment::where('wst_id', (int) $wst_id)->first();
            WstVerifiedData::create([
                'wst_id' => (int) $wst_id,
                'milestone_payment_id' => (int) $mp->id,
                'executed_length' => $request->executed_length ?? null,
                'executed_width' => $request->executed_width ?? null,
                'executed_depth' => $request->executed_depth ?? null,
                'after_picture' => $request->after_picture ?? null,
                'additional_cca' => $request->additional_cca ?? null,
                'verified_govt_share' => $request->verified_govt_share ?? null,
                'verified_community_share' => $request->verified_community_share ?? null,
                'verified_total_amount' => $request->verified_total_amount ?? null,
                'completion_date' => $request->completion_date ?? null,
                'completion_year' => $request->completion_year ?? null,
                'water_saving_percentage' => $request->water_saving_percentage ?? null,
                'water_losses_before' => $request->water_losses_before ?? null,
                'water_losses_after' => $request->water_losses_after ?? null,
                'completion_status' => $request->wst_vd_completion_status ?? "Pending",
                'remarks' => $request->wst_vd_remarks ?? null,
            ]);
            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'verified added successfully'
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

    // update api

    public function updateWST(Request $request, $wst_id)
    {
        try {
            $wst = WstBase::findOrFail((int) $wst_id);

            $mixLiningType = null;
            $liningType = TypeOfLining::find($request->lining_type_id);

            if ($liningType && !empty($request->mix_lining_type) && strtolower($liningType->lining_type) === 'mix') {
                $mixLiningType = is_array($request->mix_lining_type)
                    ? implode(',', $request->mix_lining_type)
                    : $request->mix_lining_type;
            }

            $wst->update([
                'zone_id' => (int) $request->zone_id,
                'division_id' => (int) $request->division_id,
                'district_id' => (int) $request->district_id,
                'tehsil_id' => (int) $request->tehsil_id,
                'wst_name' => $request->wst_name,
                'uc' => $request->uc,
                'village' => $request->village,
                'type_of_structure' => $request->type_of_structure,
                'lining_type_id' => (int) $request->lining_type_id,
                'mix_lining_type' => $mixLiningType,
                'irrigation_type_id' => (int) $request->irrigation_type_id,
                'previous_scheme_name' => $request->previous_scheme_name,
                'previous_lining_length' => $request->previous_lining_length,
                'previous_type_of_lining' => $request->previous_type_of_lining,
                'previous_type_of_irrigation' => $request->previous_type_of_irrigation,
                'non_canal_source' => $request->non_canal_source,
                'other_src' => $request->non_canal_source === "Other Source" ? $request->other_src : null,
                'financial_year' => $request->financial_year,
                'status' => $request->wst_status,
                'comments' => $request->wst_comments,
            ]);

            /* Update irrigation source */
            if ($request->filled('irrigation_class')) {

                $irrigation = WstIrrigationSource::firstOrNew(['wst_id' => (int) $wst_id]);

                $data = [
                    'irrigation_class' => $request->irrigation_class,
                    'canal_type' => null,
                    'canal' => null,
                    'distri' => null,
                    'branch' => null,
                    'minor' => null,
                    'non_canal_source_type' => null,
                    'tube_well_name' => null,
                    'nallah_name' => null,
                    'stream_name' => null,
                    'spring_name' => null,
                    'river_name' => null,
                    'dug_well_name' => null,
                    'other_source_name' => null,
                ];

                if ($request->irrigation_class === 'Canal Command Area') {
                    $data['canal_type'] = $request->canal_type;
                    $data['canal'] = $request->canal;
                    $data['distri'] = $request->distri;
                    $data['branch'] = $request->branch;
                    $data['minor'] = $request->minor;
                } else {
                    $data['non_canal_source_type'] = $request->non_canal_source_type;

                    $map = [
                        'Tube Well' => 'tube_well_name',
                        'Nallah' => 'nallah_name',
                        'Stream' => 'stream_name',
                        'Spring' => 'spring_name',
                        'River' => 'river_name',
                        'Dug Well' => 'dug_well_name',
                        'Other Source' => 'other_source_name',
                    ];

                    if (isset($map[$request->non_canal_source_type])) {
                        $data[$map[$request->non_canal_source_type]] = $request->source_name;
                    }
                }

                $irrigation->update($data);
            }

            return response()->json(['success' => true, 'message' => 'WST updated successfully']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 500);
        }
    }


    public function updateWUA(Request $request, $wst_id, $wua_id)
    {
        try {
            $wua = WstUserAssociation::where('id', (int) $wua_id)
                ->where('wst_id', (int) $wst_id)
                ->firstOrFail();

            if ($request->hasFile('picture')) {
                $wua->picture = $request->file('picture')->store('wst_pictures', 'public');
            }

            $wua->update([
                'reg_no' => $request->reg_no,
                'registration_date' => $request->registration_date,
                'coordinates' => $request->coordinates,
                'president_name' => $request->president_name,
                'cnic' => $request->cnic,
                'contact' => $request->contact,
                'total_shareholders' => $request->total_shareholders,
                'male_member' => $request->male_member,
                'female_member' => $request->female_member,
                'total_members' => $request->total_members,
                'gca' => $request->gca,
                'cca' => $request->cca,
                'wst_length' => $request->wst_length,
                'wst_width' => $request->wst_width,
                'wst_depth' => $request->wst_depth,
                'storage_capacity_m3' => $request->storage_capacity_m3,
                'storage_capacity_gallon' => $request->storage_capacity_gallon,
                'design_discharge_cusec' => $request->design_discharge_cusec,
                'design_discharge_lps' => $request->design_discharge_lps,
                'comments' => $request->wst_ua_comments,
                'status' => $request->wst_ua_status,
            ]);

            return response()->json(['success' => true, 'message' => 'WUA updated']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 500);
        }
    }


    public function updateTechnicalSanction(Request $request, $wst_id, $ts_id)
    {
        try {
            $ts = WstIssuanceTs::where('id', (int) $ts_id)
                ->where('wst_id', (int) $wst_id)
                ->firstOrFail();

            $ts->update([
                'issuance_date' => $request->issuance_date,
                'govt_share' => $request->govt_share,
                'community_share' => $request->community_share,
                'work_order_date' => $request->work_order_date,
                'comments' => $request->wst_ts_comments,
                'completion_status' => $request->wst_ts_completion_status,
                'revised_ts' => $request->revised_ts,
            ]);

            return response()->json(['success' => true, 'message' => 'Technical sanction updated']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 500);
        }
    }


    public function updateMilestonePayment(Request $request, $wst_id, $mp_id)
    {
        try {
            $mp = WstMilestonePayment::where('id', (int) $mp_id)
                ->where('wst_id', (int) $wst_id)
                ->firstOrFail();

            $ts = WstIssuanceTs::where('wst_id', (int) $wst_id)->firstOrFail();

            if ($request->filled('payment_criteria')) {

                $data = [
                    'ts_id' => (int) $ts->id,
                    'payment_criteria' => $request->payment_criteria,
                ];

                if ($request->payment_criteria === 'All Milestone Payments Released') {
                    $data['amount_1st_bill'] = $request->amount_1st_bill ?: null;
                    $data['date_1st_bill']   = $request->date_1st_bill ?: null;

                    $data['amount_2nd_bill'] = $request->amount_2nd_bill ?: null;
                    $data['date_2nd_bill']   = $request->date_2nd_bill ?: null;

                    $data['amount_3rd_bill'] = $request->amount_3rd_bill ?: null;
                    $data['date_3rd_bill']   = $request->date_3rd_bill ?: null;

                    $data['amount_4th_bill'] = $request->amount_4th_bill ?: null;
                    $data['date_4th_bill']   = $request->date_4th_bill ?: null;

                    $data['date_final_bill'] = $request->date_final_bill ?: null;
                }

                $data['amount_1st_bill']  = $request->amount_1st_bill ?: null;
                $data['date_1st_bill']    = $request->date_1st_bill ?: null;
                $data['amount_final_bill'] = $request->amount_final_bill ?: null;
                $data['status'] = $request->wst_mp_status ?? $mp->status;
                $data['comments'] = $request->wst_mp_remarks ?: null;

                $mp->update($data);

                if ($request->is_revised_ts  == 1) {
                    WstRevisedTs::where('mp_id', $mp->id)->update([
                        'wst_id' => (int) $wst_id,
                        'ts_id' => (int) $ts->id,
                        'revised_issuance_date' => $request->revised_issuance_date,
                        'revised_total_amount' => $request->revised_total_amount,
                        'revised_govt_share' => $request->revised_govt_share,
                        'revised_community_share' => $request->revised_community_share,
                        'work_order_date' => $ts->work_order_date,
                        'comments' => $ts->wst_ts_comments ?? null,
                        'completion_status' => $ts->wst_ts_completion_status == "Completed" ? "Completed" :'Pending'
                    ]);
                }
            }

            return response()->json([
                'success' => true,
                'statusCode' => 200,
                'message' => 'update successfully',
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


    public function updateVerifiedData(Request $request, $wst_id, $vd_id)
    {
        try {
            $vd = WstVerifiedData::where('id', (int) $vd_id)
                ->where('wst_id', (int) $wst_id)
                ->firstOrFail();

            $vd->update([
                'executed_length' => $request->executed_length,
                'executed_width' => $request->executed_width,
                'executed_depth' => $request->executed_depth,
                'after_picture' => $request->after_picture,
                'additional_cca' => $request->additional_cca,
                'verified_govt_share' => $request->verified_govt_share,
                'verified_community_share' => $request->verified_community_share,
                'verified_total_amount' => $request->verified_total_amount,
                'completion_date' => $request->completion_date,
                'completion_year' => $request->completion_year,
                'water_saving_percentage' => $request->water_saving_percentage,
                'water_losses_before' => $request->water_losses_before,
                'water_losses_after' => $request->water_losses_after,
                'completion_status' => $request->wst_vd_completion_status,
                'remarks' => $request->wst_vd_remarks,
            ]);

            return response()->json(['success' => true, 'message' => 'Verified data updated']);
        } catch (\Throwable $th) {
            return response()->json(['success' => false, 'error' => $th->getMessage()], 500);
        }
    }

    public function deleteWst($id)
    {
        try {
            $wst = WstBase::find($id);

            if (!$wst) {
                return response()->json([
                    'success' => false,
                    'message' => 'WST not found',
                    'statusCode' => 404
                ]);
            }

            DB::beginTransaction();

            // Delete related irrigation sources
            WstIrrigationSource::where('wst_id', $id)->delete();

            // Delete related milestone payments
            WstMilestonePayment::where('wst_id', $id)->delete();

            // Delete related verified data
            WstVerifiedData::where('wst_id', $id)->delete();

            // Delete related technical sanctions
            WstIssuanceTs::where('wst_id', $id)->delete();

            // Delete related WUA (including picture if exists)
            $wua = WstUserAssociation::where('wst_id', $id)->first();
            // if ($wua && $wua->picture && \Storage::disk('public')->exists($wua->picture)) {
            //     \Storage::disk('public')->delete($wua->picture);
            // }
            WstUserAssociation::where('wst_id', $id)->delete();

            // Delete the WST itself
            $wst->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'WST deleted successfully',
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting WST',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function update(Request $request, $id)
    {
        DB::beginTransaction();
        try {
            $wst = WstBase::find($id);

            if (!$wst) {
                return response()->json([
                    'success' => false,
                    'message' => 'WST not found',
                    'statusCode' => 404
                ]);
            }

            // ---------- MIX LINING ----------
            $mixLiningType = null;
            $liningType = TypeOfLining::find($request->lining_type_id);
            if ($liningType && !empty($request->mix_lining_type) && strtolower($liningType->lining_type) === 'mix') {
                $mixLiningType = is_array($request->mix_lining_type)
                    ? implode(',', $request->mix_lining_type)
                    : $request->mix_lining_type;
            }

            // ---------- UPDATE WST BASE ----------
            $wst->update([
                'zone_id' => (int) $request->zone_id,
                'division_id' => (int) $request->division_id,
                'district_id' => (int) $request->district_id,
                'tehsil_id' => (int) $request->tehsil_id,
                'wst_name' => $request->wst_name,
                'uc' => $request->uc,
                'village' => $request->village,
                'type_of_structure' => $request->type_of_structure,
                'lining_type_id' => (int) $request->lining_type_id,
                'mix_lining_type' => $mixLiningType,
                'irrigation_type_id' => (int) $request->irrigation_type_id,
                'financial_year' => $request->financial_year,
                'status' => $request->wst_status,
                'comments' => $request->wst_comments,
            ]);

            // ---------- IRRIGATION SOURCE ----------
            WstIrrigationSource::where('wst_id', $id)->delete();

            if ($request->filled('irrigation_class')) {
                $data = [
                    'wst_id' => $id,
                    'irrigation_class' => $request->irrigation_class
                ];

                if ($request->irrigation_class === 'Canal Command Area') {
                    $data += [
                        'canal_type' => $request->canal_type,
                        'canal' => $request->canal,
                        'distri' => $request->distri,
                        'branch' => $request->branch,
                        'minor' => $request->minor,
                    ];
                } else {
                    $data['non_canal_source_type'] = $request->non_canal_source_type;
                    $data['other_source_name'] = $request->source_name;
                }

                WstIrrigationSource::create($data);
            }

            // ---------- WUA ----------
            $wua = WstUserAssociation::where('wst_id', $id)->first();
            if ($wua) {
                $wua->update([
                    'president_name' => $request->president_name,
                    'cnic' => $request->cnic,
                    'contact' => $request->contact,
                    'total_shareholders' => $request->total_shareholders,
                    'male_member' => $request->male_member,
                    'female_member' => $request->female_member,
                    'total_members' => $request->total_members,
                    'gca' => $request->gca,
                    'cca' => $request->cca,
                    'wst_length' => $request->wst_length,
                    'wst_width' => $request->wst_width,
                    'wst_depth' => $request->wst_depth,
                    'comments' => $request->wst_ua_comments,
                    'status' => $request->wst_ua_status,
                ]);
            }

            // ---------- TS ----------
            WstIssuanceTs::where('wst_id', $id)->update([
                'issuance_date' => $request->issuance_date,
                'govt_share' => $request->govt_share,
                'community_share' => $request->community_share,
                'work_order_date' => $request->work_order_date,
                'comments' => $request->wst_ts_comments,
                'completion_status' => $request->wst_ts_completion_status,
            ]);

            // ---------- VERIFIED DATA ----------
            WstVerifiedData::where('wst_id', $id)->update([
                'executed_length' => $request->executed_length,
                'executed_width' => $request->executed_width,
                'executed_depth' => $request->executed_depth,
                'completion_date' => $request->completion_date,
                'completion_year' => $request->completion_year,
                'completion_status' => $request->wst_vd_completion_status,
                'remarks' => $request->wst_vd_remarks,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'WST updated successfully',
                'statusCode' => 200
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error updating WST',
                'error' => $th->getMessage(),
                'statusCode' => 500
            ]);
        }
    }

    public function updateStatus(Request $request, $wst_id)
    {
        // accept multiple possible keys
        $status = $request->wst_status
            ?? $request->status
            ?? $request->input('wst_status')
            ?? $request->input('status');

        if (!$status) {
            return response()->json([
                'success' => false,
                'message' => 'Status not provided'
            ], 422);
        }

        $wc = WstBase::find((int)$wst_id);

        if (!$wc) {
            return response()->json([
                'success' => false,
                'message' => 'wst not found'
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
}
