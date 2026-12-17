<?php

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();
config([
    'database.default' => 'sqlite',
    'database.connections.sqlite.database' => ':memory:',
    'database.connections.sqlite.url' => null,
    'session.driver' => 'array',
]);
DB::purge('sqlite');
Artisan::call('migrate', ['--force' => true]);

function check(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

function requestPage(string $method, string $path, array $data = []): string
{
    $kernel = app(Illuminate\Contracts\Http\Kernel::class);
    $request = Request::create($path, $method, $data + ['_token' => session()->token()]);
    $response = $kernel->handle($request);
    check($response->getStatusCode() === ($method === 'GET' ? 200 : 302), "$method $path: ".$response->getStatusCode());
    $kernel->terminate($request, $response);
    return $response->getContent();
}

requestPage('GET', '/');
requestPage('POST', '/categorias', ['name' => 'Cursos']);
$id = DB::table('categories')->where('name', 'Cursos')->value('id');
check((bool) $id, 'Categoria ausente');
$data = ['description' => 'Bolsa', 'category_id' => $id, 'kind' => 'receita', 'day' => '2026-11-05'];
requestPage('POST', '/lancamentos', $data + ['amount' => '100,50']);
requestPage('POST', '/lancamentos', ['kind' => 'despesa', 'amount' => '0.05'] + $data);
requestPage('POST', '/lancamentos', $data + ['amount' => '-2']);
check(DB::table('entries')->count() === 2, 'Validação incorreta');
check(str_contains(requestPage('GET', '/?mes=2026-11'), 'R$ 100,45'), 'Saldo incorreto');
check(!str_contains(requestPage('GET', '/?mes=2026-12'), 'Bolsa'), 'Filtro incorreto');
requestPage('DELETE', "/categorias/$id");
check(DB::table('categories')->where('id', $id)->exists(), 'Categoria em uso removida');
requestPage('POST', '/lancamentos/1', $data + ['amount' => '10']);
check(DB::table('entries')->find(1)->cents === 1000, 'Falha ao editar');
requestPage('DELETE', '/lancamentos/1');
requestPage('DELETE', '/lancamentos/2');
requestPage('DELETE', "/categorias/$id");
check(!DB::table('categories')->where('id', $id)->exists(), 'Falha ao excluir');
echo "Fluxo financeiro validado.\n";
