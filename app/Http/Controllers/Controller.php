use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\MyClient;

class MyClientController extends Controller
{
public function store(Request $request)
{
$request->validate([
'name' => 'required|string',
'slug' => 'required|string|unique:my_client,slug',
'client_logo' => 'nullable|image|max:2048',
// validasi lainnya...
]);

// Upload client_logo ke S3 kalau ada
if ($request->hasFile('client_logo')) {
$path = $request->file('client_logo')->store('client_logos', 's3');
$url = Storage::disk('s3')->url($path);
} else {
$url = 'no-image.jpg';
}

$client = MyClient::create([
'name' => $request->name,
'slug' => $request->slug,
'is_project' => $request->is_project ?? '0',
'self_capture' => $request->self_capture ?? '1',
'client_prefix' => $request->client_prefix,
'client_logo' => $url,
'address' => $request->address,
'phone_number' => $request->phone_number,
'city' => $request->city,
'created_at' => now(),
'updated_at' => now(),
]);

return response()->json($client);
}
}