{if !empty($najsocialfloat_links)}
  <nav class="naj-social-float{if !empty($najsocialfloat_hide_mobile)} naj-social-float--hide-mobile{/if}" style="--naj-social-top: {$najsocialfloat_top|intval}%;" aria-label="{l s='Social networks' mod='jooim_socialfloat'}">
    <ul class="naj-social-float__list">
      {foreach from=$najsocialfloat_links item=link}
        <li class="naj-social-float__item naj-social-float__item--{$link.key|escape:'html':'UTF-8'}">
          <a class="naj-social-float__link" href="{$link.url|escape:'html':'UTF-8'}" target="_blank" rel="noopener noreferrer" title="{$link.label|escape:'html':'UTF-8'}">
            <span class="naj-social-float__label">{$link.label|escape:'html':'UTF-8'}</span>
            <span class="naj-social-float__icon" aria-hidden="true">
              <img src="{$link.icon|escape:'html':'UTF-8'}" alt="" loading="lazy" width="17" height="17">
            </span>
          </a>
        </li>
      {/foreach}
    </ul>
  </nav>
{/if}
