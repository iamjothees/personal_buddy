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
                    return '<div class=\'ts-custom-option\' style=\'display: flex; flex-direction: column;\'>' + 
                           '<span style=\'font-weight: 500;\'>' + escape(data.title) + '</span>' + 
                           (data.subtitle ? '<span style=\'font-size: 0.8rem; color: var(--text-muted);\'>' + escape(data.subtitle) + '</span>' : '') +
                           '</div>';
                }
            };
            @endif

            new window.TomSelect(this.$refs.select, config);
        }
    }"
    class="ts-wrapper-custom"
    style="width: 100%;"
>
    <select x-ref="select" {{ $multiple ? 'multiple' : '' }} {{ $attributes }} autocomplete="off">
        {{ $slot }}
    </select>
</div>
