# Admin RTL for Magento 2

Shows the Magento Admin right to left for users whose interface locale is Hebrew, Arabic, Persian, Urdu or Yiddish. Pages
for other locales are unchanged. Signed-out pages follow the default locale.

## Install

```bash
composer require studioraz/magento2-admin-rtl
bin/magento setup:upgrade
bin/magento setup:static-content:deploy --area adminhtml he_IL en_US
```

- Node.js 18 or later is required where static content is built.
- Use the `quick` (default) or `standard` strategy. `compact` shares one CSS file between all locales, so it is rejected
  for RTL admin locales.

## Hebrew font

Magento's copy of Open Sans has no Hebrew letters. The module adds them from Heebo, included under the
SIL Open Font License. They are set at the top of `view/adminhtml/web/css/rtl.css`. Latin letters and digits stay in Open
Sans.

## Turn off

Mirrored CSS stays published after the module is disabled, so clear it too:

```bash
bin/magento module:disable --clear-static-content SR_AdminRtl SR_RtlCore
```

In production mode, compile and deploy static content again afterwards.

## Adapting other modules

Admin CSS is mirrored automatically. To change that for your own files, add items in your module's `etc/di.xml`:

```xml
<type name="SR\AdminRtl\Model\Css\AdminRtlPreProcessor">
    <arguments>
        <argument name="excludedPaths" xsi:type="array">
            <item name="acme" xsi:type="string">/Acme_Module/css/widget</item>
        </argument>
        <argument name="ignoredSelectors" xsi:type="array">
            <item name="acme" xsi:type="string">\.acme-physical-</item>
        </argument>
    </arguments>
</type>
```

In developer mode, clear the published CSS after changing these lists.

## License

MIT, see `LICENSE`. The Heebo font in `view/adminhtml/web/fonts/heebo` is under the SIL Open Font License, see `OFL.txt` there.
