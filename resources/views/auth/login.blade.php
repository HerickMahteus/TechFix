@extends('layouts.guest')

@section('title', 'Entrar | TechFix')

@section('content')
<div class="tf-login-shell">
    <section class="tf-login-intro">
        <a class="tf-brand tf-login-brand" href="{{ route('login') }}" aria-label="TechFix">
            <span class="tf-brand-mark" aria-hidden="true">&gt;_</span>
            <span>TechFix</span>
        </a>

        <div class="tf-intro-copy">
            <p class="tf-eyebrow">GESTÃO PARA ASSISTÊNCIAS TÉCNICAS</p>
            <h1>Sua assistência,<br>sob controle.</h1>
            <p class="tf-intro-description">Do primeiro atendimento à entrega.<br>Clientes, equipamentos e ordens em um só lugar.</p>

            <div class="tf-login-feature">
                <span class="tf-feature-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6m-6 4h6m-6 4h3"/></svg>
                </span>
                <div>
                    <span class="tf-feature-label">ATENDIMENTO ORGANIZADO</span>
                    <strong>Ordens, diagnóstico e solução</strong>
                    <span>Acompanhe cada serviço em um só lugar.</span>
                </div>
            </div>

        </div>

        <div class="tf-login-foot">
            <span>Organização para sua equipe. Clareza para seu cliente.</span>
            <small>TECHFIX&nbsp;&nbsp; / &nbsp;&nbsp;GESTÃO INTELIGENTE</small>
        </div>

    </section>

    <section class="tf-login-panel">
        <div class="tf-login-form-wrap">
            <p class="tf-form-eyebrow">BEM-VINDO AO TECHFIX</p>
            <h2>Acesse sua conta</h2>
            <p class="tf-form-subtitle">Entre com suas credenciais para continuar.</p>

            <form method="POST" action="{{ route('login.store') }}" class="tf-login-form">
                @csrf
                <div class="tf-field">
                    <label for="email" class="form-label">E-mail</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="username">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="tf-field">
                    <label for="password" class="form-label">Senha</label>
                    <input id="password" name="password" type="password"
                           class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-check tf-remember">
                    <input id="remember" name="remember" type="checkbox" class="form-check-input" value="1">
                    <label for="remember" class="form-check-label">Manter conectado</label>
                </div>
                <button class="btn btn-primary tf-login-submit" type="submit">Entrar no sistema</button>
                <p class="tf-login-note">Acesso exclusivo para a equipe da assistência.</p>
            </form>
        </div>
        <span class="tf-login-copyright">TechFix © {{ now()->year }}</span>
    </section>
</div>
@endsection
