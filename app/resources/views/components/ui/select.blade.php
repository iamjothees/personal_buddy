@props([
    'placeholder' => 'Select an option...',
    'multiple' => false,
    'ajaxUrl' => null,
])

<div 
    x-data="{
        init() {
            let config = {
                placeholder: '{{ $placeholder }}',
                create: false,
                plugins: {{ $multiple ? "['remove_button']" : "[]" }},
            };
            
            @if($ajaxUrl)
            config.valueField = 'id';
            config.labelField = 'title';
            config.searchField = 'title';
            config.load = function(query, callback) {
                if (!query.length) return callback();
                fetch('{{ $ajaxUrl }}?q=' + encodeURIComponent(query))
                    .then(response => response.json())
                    .then(json => {
                        callback(json);
                    }).catch(()=>{
                        callback();
                    });
            };
            config.render = {
                option: function(data, escape) {
                    return '<div class=\'ts-custom-option flex flex-col\'>' + 
                           '<span class=\'font-medium\'>' + escape(data.title) + '</span>' + 
                           (data.subtitle ? '<span class=\'text-[0.8rem] text-[var(--color-text-muted)]\'>' + escape(data.subtitle) + '</span>' : '') +
                           '</div>';
                }
            };
            @endif

            new window.TomSelect(this.$refs.select, config);
        }
    }"
    class="ts-wrapper-custom w-full"
>
    <select x-ref="select" {{ $multiple ? 'multiple' : '' }} {{ $attributes }} autocomplete="off">
        {{ $slot }}
    </select>
</div>
