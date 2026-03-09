@extends('layouts.app')

@push('styles')
<style>
  /* ── FEATURED SLIDER ── */
  .featured-label {
    font-size: .76rem; font-weight: 600; letter-spacing: .14em;
    text-transform: uppercase; color: var(--accent); margin-bottom: 1rem;
    display: flex; align-items: center; gap: .6rem;
  }
  .featured-label::before {
    content: ''; width: 18px; height: 2px;
    background: var(--accent); display: inline-block;
  }

  .slider-wrap { position: relative; margin-bottom: 4rem; }

  .slider-track {
    display: flex; gap: 1.25rem;
    overflow: hidden;         /* hide overflow — JS controls transform */
    border-radius: 16px;
  }

  .slide {
    min-width: 100%; display: flex; gap: 0;
    background: rgba(80,30,160,0.08);
    border: 1px solid var(--border); border-radius: 16px;
    overflow: hidden; transition: opacity .4s;
  }

  .slide-thumb {
    width: 42%; flex-shrink: 0; min-height: 320px;
    display: flex; align-items: center; justify-content: center;
    position: relative; overflow: hidden;
  }
  .slide-thumb-icon { font-size: 5rem; position: relative; z-index: 1; }
  .slide-thumb-glow {
    position: absolute; width: 200px; height: 200px;
    border-radius: 50%; filter: blur(60px); opacity: .45; z-index: 0;
    background: var(--accent-dim);
  }
  .st-1 { background: #0d0820; }
  .st-2 { background: #0a0618; }
  .st-3 { background: #100828; }
  .st-4 { background: #0c071e; }

  .slide-body {
    padding: 2.5rem 2rem; display: flex;
    flex-direction: column; justify-content: center;
  }
  .slide-badge {
    display: inline-block; font-family: var(--mono); font-size: .68rem;
    color: var(--accent); letter-spacing: .1em; margin-bottom: .75rem;
    background: rgba(157,110,245,.08); border: 1px solid rgba(157,110,245,.18);
    padding: .22rem .7rem; border-radius: 6px;
  }
  .slide-title { font-size: 1.7rem; font-weight: 800; letter-spacing: -.03em; margin-bottom: .75rem; }
  .slide-desc { font-size: .92rem; color: var(--sub); line-height: 1.7; margin-bottom: 1.4rem; max-width: 420px; }
  .slide-tags { display: flex; flex-wrap: wrap; gap: .35rem; }
  .slide-tag { font-size: .72rem; font-weight: 500; padding: .22rem .65rem; border-radius: 5px; background: rgba(100,50,180,.1); border: 1px solid rgba(130,80,210,.2); color: var(--accent); }

  /* Slider controls */
  .slider-controls {
    display: flex; align-items: center; justify-content: center;
    gap: 1rem; margin-top: 1.25rem;
  }
  .slider-btn {
    width: 38px; height: 38px; border-radius: 50%;
    background: var(--glass); border: 1px solid var(--border);
    color: var(--text); font-size: .85rem;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all .2s;
  }
  .slider-btn:hover { background: var(--glass-hov); border-color: var(--border-hov); color: var(--accent); }
  .slider-dots { display: flex; gap: .5rem; }
  .sdot {
    width: 7px; height: 7px; border-radius: 50%;
    background: var(--dim); cursor: pointer; transition: all .2s;
  }
  .sdot.active { background: var(--accent); box-shadow: 0 0 8px rgba(157,110,245,.6); transform: scale(1.3); }

  /* ── ALL PROJECTS GRID ── */
  .proj-card { overflow: hidden; height: 100%; }
  .proj-thumb { height: 162px; position: relative; overflow: hidden; display: flex; align-items: center; justify-content: center; }
  .proj-thumb-icon { font-size: 3.2rem; position: relative; z-index: 1; }
  .thumb-1 { background: #0d0820; } .thumb-2 { background: #0a0618; }
  .thumb-3 { background: #100828; } .thumb-4 { background: #0c071e; }
  .thumb-glow { position: absolute; width: 130px; height: 130px; border-radius: 50%; filter: blur(45px); opacity: .4; z-index: 0; background: var(--accent-dim); }
  .proj-body { padding: 1.45rem; }
  .proj-engine { font-family: var(--mono); font-size: .68rem; color: var(--accent); letter-spacing: .08em; margin-bottom: .45rem; }
  .proj-title { font-size: 1.07rem; font-weight: 700; letter-spacing: -.02em; margin-bottom: .5rem; }
  .proj-desc { font-size: .86rem; color: var(--sub); margin-bottom: 1.15rem; line-height: 1.65; }
  .proj-tags { display: flex; flex-wrap: wrap; gap: .32rem; }
  .ptag { font-size: .71rem; font-weight: 500; padding: .2rem .62rem; border-radius: 5px; background: rgba(100,50,180,.1); border: 1px solid rgba(130,80,210,.2); color: var(--accent); }

  @media (max-width: 768px) {
    .slide { flex-direction: column; }
    .slide-thumb { width: 100%; min-height: 180px; }
  }
</style>
@endpush

@section('content')
<div class="wrap section">
  <div class="eyebrow">What I've built</div>
  <div class="section-title">Projects</div>

  {{-- ── FEATURED SLIDER ── --}}
  @if($featured->count())
    <div class="featured-label">Featured</div>
    <div class="slider-wrap">
      <div class="slider-track" id="sliderTrack">
        @foreach($featured as $i => $project)
          <div class="slide" data-index="{{ $i }}">
            <div class="slide-thumb {{ $project->thumb_class }}">
              <div class="slide-thumb-glow"></div>
              <div class="slide-thumb-icon">
                @if(str_starts_with($project->icon, '/'))
                  <img src="{{ $project->icon }}" alt="{{ $project->title }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                @else
                  {{ $project->icon }}
                @endif
              </div>
            </div>
            <div class="slide-body">
              <span class="slide-badge">{{ $project->engine_tag }}</span>
              <div class="slide-title">{{ $project->title }}</div>
              <p class="slide-desc">{{ $project->description }}</p>
              <div class="slide-tags">
                @foreach($project->tags as $tag)
                  <span class="slide-tag">{{ $tag }}</span>
                @endforeach
              </div>
            </div>
          </div>
        @endforeach
      </div>

      <div class="slider-controls">
        <button class="slider-btn" id="sliderPrev"><i class="fas fa-chevron-left"></i></button>
        <div class="slider-dots" id="sliderDots">
          @foreach($featured as $i => $project)
            <div class="sdot {{ $i === 0 ? 'active' : '' }}" data-index="{{ $i }}"></div>
          @endforeach
        </div>
        <button class="slider-btn" id="sliderNext"><i class="fas fa-chevron-right"></i></button>
      </div>
    </div>
  @endif

  {{-- ── ALL PROJECTS GRID ── --}}
  <div class="eyebrow mb-3" style="color:var(--sub)">All Projects</div>
  <div class="row g-3">
    @foreach($projects as $project)
      <div class="col-md-6">
        <div class="glass proj-card">
          <div class="proj-thumb {{ $project->thumb_class }}">
            <div class="thumb-glow"></div>
            <div class="proj-thumb-icon">
              @if(str_starts_with($project->icon, '/'))
                <img src="{{ $project->icon }}" alt="{{ $project->title }}" style="max-width: 100%; max-height: 100%; object-fit: contain;">
              @else
                {{ $project->icon }}
              @endif
            </div>
          </div>
          <div class="proj-body">
            <div class="proj-engine">{{ $project->engine_tag }}</div>
            <div class="proj-title">{{ $project->title }}</div>
            <p class="proj-desc">{{ $project->description }}</p>
            <div class="proj-tags">
              @foreach($project->tags as $tag)
                <span class="ptag">{{ $tag }}</span>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>
@endsection

@push('scripts')
<script>
  const track  = document.getElementById('sliderTrack');
  const dots   = document.querySelectorAll('.sdot');
  const total  = {{ $featured->count() }};
  let   current = 0;

  function goTo(index) {
    current = (index + total) % total;
    // Each slide is 100% wide, so shift by multiples of 100%
    track.style.transform = `translateX(-${current * 100}%)`;
    track.style.transition = 'transform 0.45s cubic-bezier(.25,.46,.45,.94)';
    dots.forEach((d, i) => d.classList.toggle('active', i === current));
  }

  document.getElementById('sliderNext').addEventListener('click', () => goTo(current + 1));
  document.getElementById('sliderPrev').addEventListener('click', () => goTo(current - 1));
  dots.forEach(d => d.addEventListener('click', () => goTo(+d.dataset.index)));

  // Apply overflow:hidden + display:block to track for transform to work
  track.style.display = 'flex';
  track.style.overflow = 'hidden';

  // Auto-advance every 5s
  setInterval(() => goTo(current + 1), 5000);
</script>
@endpush
