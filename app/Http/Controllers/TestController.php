<?php 

namespace App\Http\Controllers;

use App\Models\Test;
use App\Models\Product;
use App\Models\Tester;
use App\Models\TestingType; // ✅ NEW

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        $tests = Test::with('product')->latest()->paginate(10);
        return view('testlist', compact('tests'));
    }

    public function create()
    {
        $products = Product::all();
        $testers = Tester::all();
        $testingTypes = TestingType::all(); // ✅ Load types

        return view('addtest', compact('products', 'testers', 'testingTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type_of_testing' => 'required',
            'status' => 'required',
            'remarks' => 'nullable',
            'tested_by' => 'required',
            'cpri_status' => 'required|in:Pending,Approved,Rejected',
            
        ]);

        $product = Product::findOrFail($request->product_id);
        $testing_id = $product->product_code . $product->product_revision . now()->format('His');

        Test::create([
            'product_id' => $product->id,
            'testing_id' => $testing_id,
            'type_of_testing' => $request->type_of_testing,
            'status' => $request->status,
            'remarks' => $request->remarks,
            'tested_by' => $request->tested_by,
            'cpri_status' => $request->cpri_status,
        ]);

        return redirect()->route('tests.index')->with('success', 'Test created successfully.');
    }

    public function edit($id)
    {
        $test = Test::findOrFail($id);
        $products = Product::all();
        $testers = Tester::all();
        $testingTypes = TestingType::all();

        return view('edittest', compact('test', 'products', 'testers', 'testingTypes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type_of_testing' => 'required',
            'status' => 'required',
            'remarks' => 'nullable',
            'tested_by' => 'required',
            'cpri_status' => 'required|in:Pending,Approved,Rejected',
        ]);

        $test = Test::findOrFail($id);
        $product = Product::findOrFail($request->product_id);
        $testing_id = $product->product_code . $product->product_revision . now()->format('His');

        $test->update([
            'product_id' => $product->id,
            'testing_id' => $testing_id,
            'type_of_testing' => $request->type_of_testing,
            'status' => $request->status,
            'remarks' => $request->remarks,
            'tested_by' => $request->tested_by,
            'cpri_status' => $request->cpri_status,
        ]);

        return redirect()->route('tests.index')->with('success', 'Test updated successfully.');
    }

    public function destroy($id)
    {
        $test = Test::findOrFail($id);
        $test->delete();

        return redirect()->route('tests.index')->with('success', 'Test deleted successfully.');
    }
}
