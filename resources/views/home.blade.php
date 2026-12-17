@php
    $money = fn ($cents) => ($cents < 0 ? '− ' : '').'R$ '.number_format(abs($cents)/100, 2, ',', '.');
    $title = ucfirst($start->locale('pt_BR')->translatedFormat('F Y'));
@endphp
<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Saldo Simples · {{ $title }}</title>
    <link rel="stylesheet" href="/style.css">
    <script defer src="/app.js"></script>
</head>
<body>
<header><nav>
    <a href="/" class="logo"><span>≋</span> Saldo Simples</a>
    <button onclick="document.querySelector('#categories').showModal()">Categorias</button>
</nav></header>
<main>
    <div class="row heading">
        <div><small>VISÃO GERAL</small><h1>Resumo mensal</h1></div>
        <div class="row actions">
            <div class="period">
                <a aria-label="Mês anterior" href="?mes={{ $start->copy()->subMonth()->format('Y-m') }}">‹</a>
                <strong>{{ $title }}</strong>
                <a aria-label="Próximo mês" href="?mes={{ $start->copy()->addMonth()->format('Y-m') }}">›</a>
            </div>
            <button class="primary" id="new">+ Novo lançamento</button>
        </div>
    </div>
    @if($errors->any()) <p role="alert">{{ $errors->first() }}</p>
    @elseif(session('status')) <p role="status">{{ session('status') }}</p> @endif
    <section class="cards">
        <article class="balance">Saldo do mês<b>{{ $money($income - $spent) }}</b></article>
        <article><span class="dot receita">↙</span>Receitas<b>{{ $money($income) }}</b></article>
        <article><span class="dot despesa">↗</span>Despesas<b>{{ $money($spent) }}</b></article>
    </section>
    <section class="grid">
        <article>
            <div class="row tools"><h2>Lançamentos</h2>
                <input id="search" type="search" aria-label="Buscar lançamentos" placeholder="Buscar lançamentos">
            </div>
            @foreach($entries as $item)
                <div class="entry" data-search="{{ $item->description }} {{ $categories[$item->category_id]->name }} {{ $item->kind }}">
                    <span class="dot {{ $item->kind }}" aria-label="{{ $item->kind }}">{{ $item->kind === 'receita' ? '↙' : '↗' }}</span>
                    <div>{{ $item->description }}<small>{{ $categories[$item->category_id]->name }} · {{ date('d/m', strtotime($item->day)) }}</small></div>
                    <strong class="{{ $item->kind }}">{{ $item->kind === 'receita' ? '+' : '−' }} {{ $money($item->cents) }}</strong>
                    <button class="edit" data-entry="{{ json_encode($item) }}" aria-label="Editar {{ $item->description }}">Editar</button>
                </div>
            @endforeach
            <p id="empty" @if($entries->isNotEmpty()) hidden @endif>{{ $entries->isEmpty() ? 'Nenhum lançamento neste mês. Adicione uma receita ou despesa para começar.' : 'Nenhum resultado para essa busca.' }}</p>
        </article>
        <article>
            <h2>Despesas por categoria</h2>
            @forelse($groups as $id => $total)
                <div class="row group"><span>{{ $categories[$id]->name }}</span><strong>{{ $money($total) }}</strong></div>
                <div class="track"><div style="width:{{ $total / $spent * 100 }}%"></div></div>
            @empty
                <p>Ao cadastrar despesas, você verá aqui quanto gastou em cada categoria.</p>
            @endforelse
        </article>
    </section>
</main>
<dialog id="editor" aria-labelledby="dialogTitle">
    <div class="row"><h2 id="dialogTitle">Novo lançamento</h2><button class="close" aria-label="Fechar">×</button></div>
    <form method="post" action="/lancamentos" id="form">
        @csrf
        <label>Descrição<input required maxlength="90" name="description" placeholder="Ex. Supermercado"></label>
        <label>Tipo<select name="kind"><option value="despesa">Despesa</option><option value="receita">Receita</option></select></label>
        <label>Valor (R$)<input required inputmode="decimal" name="amount" placeholder="0,00" pattern="[0-9]{1,9}([.,][0-9]{1,2})?"></label>
        <label>Categoria<select required name="category_id">
            <option value="">Selecione uma categoria</option>
            @foreach($categories as $category)<option value="{{ $category->id }}">{{ $category->name }}</option>@endforeach
        </select></label>
        <label>Data<input type="date" required min="1000-01-01" max="9999-12-31" name="day" value="{{ $month === now()->format('Y-m') ? now()->toDateString() : $month.'-01' }}"></label>
        <button class="primary">Salvar lançamento</button>
    </form>
    <form id="delete" method="post" hidden class="danger">@csrf @method('DELETE')<button>Excluir lançamento</button></form>
</dialog>
<dialog id="categories" aria-labelledby="categoryTitle">
    <div class="row"><h2 id="categoryTitle">Categorias</h2><button class="close" aria-label="Fechar">×</button></div>
    <form class="row" action="/categorias" method="post">@csrf
        <input required name="name" maxlength="35" aria-label="Nova categoria" placeholder="Nova categoria"><button class="primary">Adicionar</button>
    </form>
    @foreach($categories as $category)
        <div class="row">
            <form class="row" method="post" action="/categorias/{{ $category->id }}">@csrf
                <input aria-label="Renomear {{ $category->name }}" name="name" maxlength="35" required value="{{ $category->name }}"><button>Salvar</button>
            </form>
            <form method="post" action="/categorias/{{ $category->id }}" class="danger">@csrf @method('DELETE')<button>Excluir</button></form>
        </div>
    @endforeach
</dialog>
</body>
</html>
