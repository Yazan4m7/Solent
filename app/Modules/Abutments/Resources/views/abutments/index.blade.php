@php($listPageTitle = 'Abutments')
@extends('layouts.app' ,[ 'pageSlug' => $listPageTitle])
@section('content')

    <x-page-header :title="trans('ui.dom')[$listPageTitle] ?? $listPageTitle">
        <div class="row">
            <div class="col-12 solent-config-create-row">  <a href="{{route('new-abutment-view')}}" ><button type="button" class="btn btn-secondary solent-page-primary"><i class="fa fa-plus-circle"></i> NEW ABUTMENT</button></a>   </div>
        </div>
    </x-page-header>

    <div class="row">
        <div class="col-lg-12 col-sm-12">
            <div class=" m-b-30">
                <div class="">

                    <p class="text-muted"></p>
                    <div class="">
                        <table class="table-striped table-bordered compact sunriseTable"
                               role="grid" aria-describedby="datatable_info"
                               style="width:100%">
                            <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Date Created</th>
                                </tr>
                            </thead>
                            <tbody>
                            @foreach($abutments as $abutment)
                            <tr id="{{$abutment->id}}"  class="odd clickable"  data-toggle="modal" data-target="#actionsDialog{{$abutment->id}}">
                                <td><span class="tabledit-span tabledit-identifier">{{$abutment->id}}</span><input class="tabledit-input tabledit-identifier" type="hidden" name="id" value="1" disabled=""></td>
                                <td class="tabledit-view-mode"><span class="tabledit-span">{{$abutment->name}}</span></td>
                                <td class="tabledit-view-mode"><span class="tabledit-span">{{$abutment->created_at }}</span></td>

                               </tr>


                            <div class="modal fade" tabindex="-1" role="dialog" id="actionsDialog{{$abutment->id}}">

                                <input type="hidden" name="case_id" value="{{$abutment->id}}">
                                <div class="modal-dialog modal-dialog-centered" role="document">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Abutment Actions</h5>

                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                <span aria-hidden="true">&times;</span>
                                            </button>
                                        </div>
                                        <div class="modal-body">

                                            <div class="form-group row" style="margin-bottom: 0px">
                                                <div class="form-group col-6 " style="margin-bottom: 0px">
                                                    <label for="doctor">Name: </label>
                                                    <h5 id="doctor"><b>{{$abutment->name}}</b></h5>
                                                </div>

                                            </div>

                                            <hr>

                                        </div>
                                        <div class="modal-footer fullBtnsWidth" >
                                            <div class="row"  style=" margin-right: 0px; margin-left: 0px;width:100%">


                                                <div class="row">
                                                    <!-------------------------
                                                     -------- Edit CASE --------
                                                     -------------------------->
                                                    <div class="col-12 padding5px" >
                                                        <a  href="{{route('edit-abutment-view', $abutment->id)}}">
                                                            <button type="button" class="btn btn-warning "><i class="fa-solid fa-pen-to-square"></i> Edit Abutment</button>
                                                        </a></div>
                                                </div>

                                                <div class="col-12 padding5px" >
                                                    <button type="button" class="btn btn-secondary " data-dismiss="modal" style="width:100%">Cancel</button>
                                                </div>
                                            </div>


                                        </div>



                                    </div>
                                </div>

                            </div>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
