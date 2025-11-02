
</head>
@php
    use App\Models\Milestone;
    $milestones = Milestone::where('status', 'Active')->get();
@endphp
<section class="milestone_wrapper mt-100">
    <div class="container">
        <div class="content-milestone">
            <ul>
                @foreach ($milestones as $milestone)
                    @php
                        $paragraphs = [];
                        if (preg_match_all('/<p>(.*?)<\/p>/s', $milestone->description ?? '', $matches)) {
                            $paragraphs = collect($matches[1])
                                ->filter(function ($p) {
                                    // Clean the content
                                    $clean = trim(html_entity_decode(strip_tags($p)));

                                    // Remove invisible stuff like &nbsp; or just <br>
                                    $clean = str_replace(["\xc2\xa0", ' ', '&nbsp;'], '', $clean);

                                    return $clean !== '';
                                })
                                ->map(function ($p) {
                                    return "<p>{$p}</p>"; // keep <p> wrapper
                                })
                                ->toArray();
                        }
                    @endphp

                    <li data-tab-content="{{ $milestone->year }}">
                        <div class="row justify-content-between">
                            <div class="col-lg-5">
                                <div class="image _center">
                                    <img src="{{ asset('public/admin/milestone/' . $milestone->image) }}"
                                        class="img-fluid"
                                        alt="{{ $milestone->year }}">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="explain _center">
                                    <h2 class="milestone_head">Our Milestones</h2>
                                    <div>
                                        <h4 class="title_48">{{ $milestone->year }}</h4>
                                        <p>
                                            <b>{{ $milestone->title }}</b>
                                            <br>
                                        </p>
                                        {{-- print only non-empty paragraphs --}}
                                        {!! implode('', $paragraphs) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
        <div class="milestone">
            <ul>
                @foreach ($milestones as $index => $milestone)
                    <li 
                        @if ($index == 0) data-tab-default-active @endif 
                        data-tab-to="{{ $milestone->year }}">
                        <span>{{ $milestone->year }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/animejs/3.2.1/anime.min.js"></script>
<script>
$(document).ready(function() {
    handle();
});

const configsDefault = {
    dataAttrTabName: 'data-tab-to',
    dataAttrTabContentName: 'data-tab-content',
    dataAttrTabDefaultActive: 'data-tab-default-active'
};

const handle = (configs = configsDefault) => {
    const {
        dataAttrTabName = configsDefault.dataAttrTabName,
            dataAttrTabContentName = configsDefault.dataAttrTabContentName,
            dataAttrTabDefaultActive = configsDefault.dataAttrTabDefaultActive
    } = configs;

    const tabItems = $(`*[${dataAttrTabName}]`);
    const tabContents = $(`*[${dataAttrTabContentName}]`);

    // Actions
    const addActive = el => el.addClass('active');
    const removeActive = el => el.removeClass('active');
    const addCurrent = el => el.addClass('current');
    const removeCurrent = el => el.removeClass('current');
    const loopAction = func => targets =>
        targets.each((index, el) => {
            func($(el));
        });
    const loopActionActive = (value) => targets => {
        return targets.each((index, el) => {
            const tab = $(el);
            const targetName = tab.attr(dataAttrTabName);
            if (Number(value) > Number(targetName)) {
                addActive(tab);
            } else {
                removeActive(tab);
            }
        });
    };

    // Handle clicked
    const handleClickTab = (tab, tabItems, tabContents) => {
        loopAction(removeCurrent)(tabItems);
        loopAction(removeActive)(tabContents);
        const targetName = tab.attr(dataAttrTabName);
        const targets = $(`*[${dataAttrTabContentName}='${targetName}']`);
        loopActionActive(targetName)(tabItems);
        addCurrent(tab);
        loopAction(addActive)(targets);

        // Animate the content with anime.js
        anime({
            targets: targets[0],
            translateY: [50, 0],
            opacity: [0, 1],
            duration: 800,
            easing: 'easeOutExpo'
        });
    };

    // First call
    tabItems.each((index, el) => {
        const tab = $(el);
        const isDefaultActive = tab.attr(dataAttrTabDefaultActive);

        tab.click(function() {
            handleClickTab(tab, tabItems, tabContents);
        });

        if (isDefaultActive !== undefined) {
            handleClickTab(tab, tabItems, tabContents);
        }
    });
};
</script>