@extends('layouts.app')

@section('dashboard-title')
<h3 style="margin-top: 17px; font-size: 26px; ">Result Based Monitoring Framework</h3>
@endsection

<style>
  .number-cell-box {
    background-color: #F0F4C3;
    border-radius: 5px;
    border: 2.5px solid #96D9C2;
    padding: 4px 0;
    font-family: Arial, sans-serif;
    font-size: 18px;

    /* Remove any unwanted outline */
    outline: none !important;

    /* Remove default shadows */
    box-shadow: none;

    /* Add mint shadow */
    box-shadow: 0 4px 12px rgba(150, 217, 194, 0.7);

    /* Prevent weird table rendering borders */
    /* display: block; */
  }

  .number-cell-box2 {
    background-color: #F0F4C3;
    border-radius: 5px;
    border: 2.5px solid #E1D14C;
    padding: 4px 0;
    font-family: Arial, sans-serif;
    font-size: 18px;

    /* Remove any unwanted outline */
    outline: none !important;

    /* Remove default shadows */
    box-shadow: none;

    /* Add mint shadow */
    box-shadow: 0 4px 12px rgba(244, 227, 144, 0.8);

    /* Prevent weird table rendering borders */
    display: block;
  }
</style>
@section('content')
<div class="container mx-auto py-6">
  <div class="bg-white rounded-lg shadow-lg overflow-hidden pb-6">
    <div class="overflow-x-auto">
      <table class="min-w-full">
        <thead class="bg-gray-100">
          <tr>
            <th class="px-4 py-3 text-left w-1/3" style="font-size: 18px; font-family:Roboto Condensed;font-weight: bold;">

            </th>
            <th class="border-b px-4 py-3 text-left" style="background-color: #F0F4C3;font-size: 18px;font-family:Roboto Condensed;border-color: #9CA3AF;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);"></th>
            <th class="border-b px-4 py-3 text-center " style="background-color: #F0F4C3; font-size: 22px; font-family:Roboto Condensed;font-weight:bold;border-color: #9CA3AF;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);">RESULTS</th>
            <th class="border-b px-4 py-3 text-left" style="background-color: #F0F4C3; font-size: 18px; font-family:Roboto Condensed;border-color: #9CA3AF;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);"></th>
          </tr>
        </thead>
        <thead class="bg-gray-100">
          <tr>
            <th class="border-b px-4 py-3 text-left w-1/3"
              style="font-size: 18px; font-family:Roboto Condensed; font-weight: bold; 
           border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);">
              INDICATORS:
            </th>
            <th class="border-b px-4 py-3 text-center" style="background-color: #F0F4C3;font-size: 18px;font-family:Roboto Condensed;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);">BASELINE</th>
            <th class="border-b  px-4 py-3 text-center" style="background-color: #F0F4C3; font-size: 18px; font-family:Roboto Condensed;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);">TARGETS</th>
            <th class="border-b px-4 py-3 text-center" style="background-color: #F0F4C3; font-size: 18px; font-family:Roboto Condensed;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);">ACHIEVEMENTS</th>
          </tr>
        </thead>


        <tbody class="bg-gray-100">
          <!-- PDO LEVEL INDICATORS -->
          <tr>
            <td class="border-b px-4 py-2 text-left w-1/3" style="font-size: 20px; color:black;font-family:Roboto Condensed;font-weight: bold; border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);">PDO LEVEL INDICATORS:</td>
            <td style="background-color: #F0F4C3;"></td>
            <td style="background-color: #F0F4C3;"></td>
            <td style="background-color: #F0F4C3;"></td>

          </tr>


          <!-- People regaining access -->
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">People regaining access to at least one essential service (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                1,500,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">> of which are females (Percentage)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                50
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
          </tr>

          <!-- People with enhanced resilience -->
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">People with enhanced resilience to climate risks (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                1,800,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">> of which are youth (Percentage)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                540,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">> of which are females (Percentage)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                900,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
          </tr>

          <!-- Person-days of employment -->
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Person-days of employment generated (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                14,500,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
          </tr>

          <!-- Weather forecast lead time -->
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Increase in weather forecast lead time of PMD (Days)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                3
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                5
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box">
                0
              </div>
            </td>
          </tr>

          <!-- INTERMEDIATE LEVEL INDICATORS -->
          <tr class="bg-gray-100">
            <td class="border-b border-t px-4 py-2" style="font-size: 20px; color:black;font-family:Roboto Condensed;font-weight: bold;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);border-top-width: 2px; border-top-color: #9CA3AF; 
           box-shadow: inset 0 2px 4px rgba(0,0,0,0.08);">INTERMEDIATE LEVEL INDICATORS:</td>
            <td class="border-b border-t " style="background-color: #F0F4C3;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);border-top-width: 2px; border-top-color: #9CA3AF; 
           box-shadow: inset 0 2px 4px rgba(0,0,0,0.08);"></td>
            <td class="border-b border-t " style="background-color: #F0F4C3;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);border-top-width: 2px; border-top-color: #9CA3AF; 
           box-shadow: inset 0 2px 4px rgba(0,0,0,0.08);"></td>
            <td class="border-b border-t " style="background-color: #F0F4C3;  border-bottom-width: 2px; border-bottom-color: #9CA3AF; 
           box-shadow: inset 0 -2px 4px rgba(0,0,0,0.08);border-top-width: 2px; border-top-color: #9CA3AF; 
           box-shadow: inset 0 2px 4px rgba(0,0,0,0.08);"></td>
          </tr>

          <!-- Housing units -->
          <tr>
            <td class="px-4 py-2 pl-8  text-right rbmfText">Housing units restored/reconstructed (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                97,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                9,561
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-12 text-right rbmfText">> of which female headed households and households with vulnerable women (Percentage)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                25
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-12 text-right rbmfText">> of which households with persons with disabilities (Percentage)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                5
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          </tr>

          <!-- Community flood resilience plans -->
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Community flood resilience plans prepared (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                20
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>

          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Land area benefitiing from restore irrigation systems (Hectare (Ha))</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                50,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">River basin planning studies (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                3
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Land area with improved protection through rehabilitated flood protections infrastructure (Ha)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                50,000
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Citizens' Engagement Strategy developed and rolled out (Text)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                Not Developed
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                Developed & Rolled Out
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                -
              </div>
            </td>
          </tr>

          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Registered grievances satisfactorily resolved in line with the GRM (Percentage)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                100
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          </tr>

          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Length of roads rehabilitated (Kilometers)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                20
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>

          <tr>
            <td class="px-4 py-2 pl-8 text-right rbmfText">Restoration of small community facilities (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                2
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          </tr>

          <tr>
            <td class="px-4 py-2 pl-8  text-right rbmfText">Weather radars installed and operationalized (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                4
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-2 pl-8  text-right rbmfText">Automatic Weather Stations (AWS) installed and operationalized (Number)</td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                110
              </div>
            </td>
            <td class="px-4 py-2 text-center" style="background-color: #F0F4C3; border: none;">
              <div class="number-cell-box2">
                0
              </div>
            </td>
      </table>
    </div>


  </div>
</div>
@endsection