@php($chatMessages = \Illuminate\Support\Facades\Cache::get('portfolio-chat-history-v2:'.auth()->id(), []))
@php($chatEvidence = auth()->user()->portfolios()->with('evidence')->first()?->evidence->where('status', '!=', 'idee') ?? collect())
<div x-data="{ chatOpen: @js(session()->has('portfolio_chat_open') || $errors->any()), topic: @js(old('topic', 'portfolio_info')) }" @keydown.escape.window="chatOpen = false">
    <button type="button" class="portfolio-ai-fab" @click="chatOpen = true" aria-label="Open AI portfoliochat" title="AI portfoliochat">
        <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">
            <path d="M13 8h19a4 4 0 0 1 4 4v21a4 4 0 0 1-4 4H21l-8 6v-6a4 4 0 0 1-4-4V12a4 4 0 0 1 4-4Z" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linejoin="round"/>
            <text x="16" y="29" fill="currentColor" font-family="Arial, sans-serif" font-size="14" font-weight="700">AI</text>
            <path d="m37 5 1.4 3.6L42 10l-3.6 1.4L37 15l-1.4-3.6L32 10l3.6-1.4L37 5Z" fill="currentColor"/>
        </svg>
    </button>

    <div x-cloak x-show="chatOpen" x-transition.opacity class="portfolio-ai-chat-backdrop" @click.self="chatOpen = false">
        <section class="portfolio-ai-chat-window" role="dialog" aria-modal="true" aria-labelledby="portfolio-ai-chat-title" @click.stop>
            <aside class="portfolio-ai-chat-history">
                <h2 id="portfolio-ai-chat-title">Chat geschiedenis</h2>
                @forelse(collect($chatMessages)->where('role', 'user') as $message)
                    <div class="portfolio-ai-history-item">{{ \Illuminate\Support\Str::limit($message['content'], 46) }}</div>
                @empty
                    <p class="portfolio-ai-history-empty">Je vragen verschijnen hier.</p>
                @endforelse
            </aside>
            <div class="portfolio-ai-chat-main">
                <header class="portfolio-ai-chat-header">
                    <div><strong>Portfolio chat</strong><span>Antwoorden op basis van de Deltion Xerte-module</span></div>
                    <button type="button" class="portfolio-ai-chat-close" @click="chatOpen = false" aria-label="Chat sluiten">×</button>
                </header>
                <div class="portfolio-ai-chat-messages" x-ref="chatMessages">
                    @forelse($chatMessages as $message)
                        <div class="portfolio-ai-message {{ $message['role'] === 'user' ? 'is-user' : 'is-assistant' }}">{{ $message['content'] }}</div>
                    @empty
                        <div class="portfolio-ai-message is-assistant">Hoi! Stel gerust een vraag over je kerntaken, werkprocessen of bewijsstukken.</div>
                    @endforelse
                </div>
                @if($errors->has('question'))<p class="portfolio-ai-chat-error">{{ $errors->first('question') }}</p>@endif
                <form method="POST" action="{{ route('portfolio-chat.send') }}" class="portfolio-ai-chat-compose">
                    @csrf
                    <div class="portfolio-ai-chat-options">
                        <label>Waar gaat je vraag over?
                            <select name="topic" x-model="topic" required>
                                <option value="evidence_review" @disabled($chatEvidence->isEmpty())>Mijn bewijsstuk en werkproces</option>
                                <option value="portfolio_info">Algemene portfolio-informatie Software Developer</option>
                            </select>
                        </label>
                        <label x-show="topic === 'evidence_review'" x-cloak>Welk bewijsstuk?
                            <select name="evidence_id" :required="topic === 'evidence_review'">
                                <option value="">Kies een bewijsstuk</option>
                                @foreach($chatEvidence as $evidence)
                                    <option value="{{ $evidence->id }}" @selected((string) old('evidence_id') === (string) $evidence->id)>{{ $evidence->title ?: 'Bewijsstuk '.$evidence->item_number }} · werkproces {{ $evidence->work_process }}</option>
                                @endforeach
                            </select>
                        </label>
                        @if($chatEvidence->isEmpty())<p class="portfolio-ai-chat-hint" x-show="topic === 'evidence_review'">Lever eerst een bewijsstuk in via je portfolio-overzicht.</p>@endif
                    </div>
                    <label class="portfolio-ai-chat-input-wrap">
                        <span class="sr-only">Typ je vraag</span>
                        <input name="question" required maxlength="2000" value="{{ old('question') }}" :placeholder="topic === 'evidence_review' ? 'Bijvoorbeeld: wat kan ik verbeteren?' : 'Bijvoorbeeld: hoe bouw ik mijn portfolio op?'" autocomplete="off">
                        <button type="submit" aria-label="Vraag versturen"><svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="m21 3-7.2 18-3.2-7.6L3 10.2 21 3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m10.6 13.4 4.2-4.2" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg></button>
                    </label>
                </form>
            </div>
        </section>
    </div>
</div>
