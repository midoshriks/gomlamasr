<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\User;
class DocumentsController extends Controller
{
    /**
     * assign roles
     */
    public function __construct()
    {
        $this->middleware('can:view_document',     ['only' => ['index', 'show']]);
        $this->middleware('can:create_document',   ['only' => ['create', 'store']]);
        $this->middleware('can:edit_document',     ['only' => ['edit', 'update']]);
        $this->middleware('can:delete_document',   ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $documents=Document::orderBy('id','desc')->get();

        $sent_documents=Document::where([['read',false],['comment','!=',null]])->get();

        foreach($sent_documents as $sent_document)
        {
            $sent_document->update([
                'read'=>true
            ]);
        }

        return view('admin.pages.documents.index',compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $users=User::all();

        return view('admin.pages.documents.create',compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Document::create($request->except('_method','_token'));

        session()->flash('success',__('Document request created successfully'));

        return redirect()->route('documents.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $document=Document::findOrFail($id);

        if(!empty($document['comment']))
        {
            $document->update(['read'=>true]);
        }

        $document=Document::findOrFail($id);

        return view('admin.pages.documents.show',compact('document'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $document=Document::findOrFail($id);
        $users=User::all();

        return view('admin.pages.documents.edit',compact('document','users'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        Document::where('id',$id)->update($request->except('_method','_token'));

        session()->flash('success',__('Document request updated successfully'));
        
        return redirect()->route('documents.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Document::where('id',$id)->delete();

        session()->flash('success',__('Document request deleted successfully'));
        
        return redirect()->route('documents.index');
    }
}
