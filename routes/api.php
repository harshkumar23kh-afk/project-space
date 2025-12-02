use App\Models\Item;
use Illuminate\Http\Request;

Route::get('/items', function () {
    return Item::all();
});

Route::post('/items', function (Request $request) {
    return Item::create($request->all());
});

Route::put('/items/{item}', function (Request $request, Item $item) {
    $item->update($request->all());
    return $item;
});

Route::delete('/items/{item}', function (Item $item) {
    return $item->delete();
});
