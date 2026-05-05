<?php
use Illuminate\Support\Facades\Route;


//inventories
Route::group([],function(){
    Route::get('inventories/{id}/stock','InventoryController@stock')->name('inventories.stock');
    Route::post('inventories/import','InventoryController@import');
    Route::post('inventories/restore','InventoryController@restore')->name('inventories.restore');
    Route::get('inventories/trash','InventoryController@trash');
    Route::delete('inventories/archive','InventoryController@archive')->name('inventory.archive');
    Route::resource('inventories','InventoryController');
    Route::get('inventories/changeStatus/{id}/{clmn}','InventoryController@changeStatus');
    Route::get('inventories/getInventorie/{id}','InventoryController@getInventory');
    Route::post('inventory/uploadImages','InventoryController@uploadImages');
    Route::get('getAllInventories','InventoryController@getAllInventories');
    Route::get('/last-inventories'             ,'InventoryController@last_index')->name('lastInventories');
    Route::get('/inventoryQ'                    ,'InventoryController@index')->name('inventoryQ');
    Route::post('/inventoryQ-list'               ,'InventoryController@list')->name('inventoryQList');
    Route::get('/inventoryQ/destroy/{id?}'       ,'InventoryController@destroy')->name('inventoryQDestroy');
  });


?>
