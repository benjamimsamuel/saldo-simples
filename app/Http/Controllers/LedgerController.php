<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LedgerController
{
    public function index(Request $request)
    {
        $month = $request->query('mes');
        if (!is_string($month) || !preg_match('/^[1-9][0-9]{3}-(0[1-9]|1[012])$/D', $month)) {
            $month = now()->format('Y-m');
        }
        $start = Carbon::parse($month.'-01');
        $categories = DB::table('categories')->orderBy('name')->get()->keyBy('id');
        $entries = DB::table('entries')->whereBetween('day', [
            $start->toDateString(), $start->copy()->endOfMonth()->toDateString(),
        ])->orderByDesc('day')->orderByDesc('id')->get();

        $income = $entries->where('kind', 'receita')->sum('cents');
        $expenses = $entries->where('kind', 'despesa');
        $spent = $expenses->sum('cents');
        $groups = $expenses->groupBy('category_id')->map(fn ($rows) => $rows->sum('cents'))->sortDesc();

        return view('home', compact('month', 'start', 'categories', 'entries', 'income', 'spent', 'groups'));
    }

    public function save(Request $request, ?int $id = null)
    {
        $data = $request->validate([
            'description' => 'required|string|max:90',
            'kind' => 'required|in:receita,despesa',
            'category_id' => 'required|integer|exists:categories,id',
            'day' => 'required|date_format:Y-m-d|after_or_equal:1000-01-01',
            'amount' => ['required', 'string', 'regex:/^[0-9]{1,9}([.,][0-9]{1,2})?$/D'],
        ], [
            'amount.regex' => 'Use um valor como 1250,50, sem separador de milhar.',
            'category_id.exists' => 'Escolha uma categoria existente.',
        ]);
        [$whole, $fraction] = array_pad(explode('.', str_replace(',', '.', $data['amount'])), 2, '');
        $data['cents'] = (int) $whole * 100 + (int) str_pad($fraction, 2, '0');
        unset($data['amount']);
        if ($data['cents'] < 1) {
            return back()->withErrors('Informe um valor maior que zero.')->withInput();
        }

        $this->persist('entries', $id, $data);

        return redirect()->route('home', ['mes' => substr($data['day'], 0, 7)])
            ->with('status', 'Lançamento salvo.');
    }

    public function remove(int $id)
    {
        abort_unless(DB::table('entries')->delete($id), 404);
        return back()->with('status', 'Lançamento excluído.');
    }

    public function category(Request $request, ?int $id = null)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:35', Rule::unique('categories')->ignore($id)],
        ], ['name.unique' => 'Essa categoria já existe.']);
        $this->persist('categories', $id, $data);
        return back()->with('status', 'Categoria salva.');
    }

    public function removeCategory(int $id)
    {
        if (DB::table('entries')->where('category_id', $id)->exists()) {
            return back()->withErrors('A categoria está em uso. Altere os lançamentos antes de excluí-la.');
        }
        abort_unless(DB::table('categories')->delete($id), 404);
        return back()->with('status', 'Categoria excluída.');
    }

    private function persist(string $table, ?int $id, array $data): void
    {
        if ($id === null) {
            DB::table($table)->insert($data);
            return;
        }
        $query = DB::table($table)->where('id', $id);
        abort_unless($query->exists(), 404);
        $query->update($data);
    }
}
