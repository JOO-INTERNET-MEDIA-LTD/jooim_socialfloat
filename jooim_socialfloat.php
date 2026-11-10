<?php
/**
 * Floating social sidebar for PrestaShop.
 * Reads social URLs from ps_socialfollow configuration keys and renders
 * a left-side slide-out social menu on the storefront.
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class Jooim_Socialfloat extends Module
{
    const DEFAULT_TOP = 35;
    const DEFAULT_HIDE_MOBILE = 1;

    private $templateFile;

    private $networks = [
        'FACEBOOK' => ['key' => 'facebook', 'label' => 'Facebook'],
        'INSTAGRAM' => ['key' => 'instagram', 'label' => 'Instagram'],
        'YOUTUBE' => ['key' => 'youtube', 'label' => 'YouTube'],
        'TIKTOK' => ['key' => 'tiktok', 'label' => 'TikTok'],
        'LINKEDIN' => ['key' => 'linkedin', 'label' => 'LinkedIn'],
        'PINTEREST' => ['key' => 'pinterest', 'label' => 'Pinterest'],
        'TWITTER' => ['key' => 'twitter', 'label' => 'Twitter / X'],
        'VIMEO' => ['key' => 'vimeo', 'label' => 'Vimeo'],
        'RSS' => ['key' => 'rss', 'label' => 'RSS'],
        'DISCORD' => ['key' => 'discord', 'label' => 'Discord'],
    ];

    public function __construct()
    {
        $this->name = 'jooim_socialfloat';
        $this->tab = 'front_office_features';
        $this->version = '1.00.00';
        $this->author = 'JOO INTERNET MEDIA LTD';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Floating Social Media Buttons');
        $this->description = $this->l('Displays ps_socialfollow links as a left-side slide-out social sidebar.');
        $this->ps_versions_compliancy = ['min' => '8.0.0', 'max' => '9.99.99'];
        $this->templateFile = 'module:' . $this->name . '/views/templates/hook/sidebar.tpl';
    }

    public function install()
    {
        if (Module::isEnabled('najsocialfloat')) {
            $this->_errors[] = $this->l('Disable the old najsocialfloat module before installing this module. Existing settings are retained.');
            return false;
        }
        if (!parent::install()) { return false; }
        // Keep legacy keys so an existing merchant configuration survives the identity migration.
        foreach (['NAJSOCIALFLOAT_TOP'=>self::DEFAULT_TOP, 'NAJSOCIALFLOAT_HIDE_MOBILE'=>self::DEFAULT_HIDE_MOBILE] as $key=>$value) {
            if (Configuration::get($key) === false && !Configuration::updateValue($key, $value)) { return false; }
        }
        return $this->registerHook('actionFrontControllerSetMedia')
            && $this->registerHook('displayBeforeBodyClosingTag') && $this->registerHook('displayFooter');
    }

    public function uninstall()
    {
        // Retain merchant preferences and ps_socialfollow URLs for rollback/reinstallation.
        return parent::uninstall();
    }

    public function getContent()
    {
        if (Shop::getContext() !== Shop::CONTEXT_SHOP) {
            return $this->displayWarning($this->l('Select one shop to configure this module.'));
        }
        require_once __DIR__.'/classes/PortfolioAdmin.php';
        if (!JooimPortfolioAdmin::authorize($this, ['submitNajSocialFloat', 'checkSocialfloatUpdate'], $this->context)) {
            return $this->displayError($this->l('Invalid request.'));
        }
        $output = '';
        if (Tools::isSubmit('checkSocialfloatUpdate')) { $this->checkPortfolioUpdate(); }


        if (Tools::isSubmit('submitNajSocialFloat')) {
            $top = filter_var(Tools::getValue('NAJSOCIALFLOAT_TOP'), FILTER_VALIDATE_INT);
            if ($top === false || $top < 5 || $top > 90) {
                $output .= $this->displayError($this->l('Top position must be between 5 and 90 percent.'));
            } else {
                Configuration::updateValue('NAJSOCIALFLOAT_TOP', $top);
                Configuration::updateValue('NAJSOCIALFLOAT_HIDE_MOBILE', Tools::getValue('NAJSOCIALFLOAT_HIDE_MOBILE') === '1' || Tools::getValue('NAJSOCIALFLOAT_HIDE_MOBILE') === 1 ? 1 : 0);
                $this->_clearCache($this->templateFile);
                $output .= $this->displayConfirmation($this->l('Settings updated.'));
            }
        }

        $output .= $this->renderForm();
        $output .= '<div class="alert alert-info">' .
            $this->l('Social URLs are taken from the standard ps_socialfollow module. Configure the links there; this module only changes their frontend display.') .
            '</div>';

        return JooimPortfolioAdmin::render($this, $this->portfolioPanels().'<!--jooim-settings-->'.$output, $this->context, $this->_path);
    }

    protected function renderForm()
    {
        $fieldsForm = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Floating sidebar settings'),
                    'icon' => 'icon-cogs',
                ],
                'input' => [
                    [
                        'type' => 'text',
                        'label' => $this->l('Vertical position from top (%)'),
                        'name' => 'NAJSOCIALFLOAT_TOP',
                        'desc' => $this->l('Recommended: 30-45. The sidebar is vertically centered around this point.'),
                    ],
                    [
                        'type' => 'switch',
                        'label' => $this->l('Hide on mobile'),
                        'name' => 'NAJSOCIALFLOAT_HIDE_MOBILE',
                        'is_bool' => true,
                        'values' => [
                            ['id' => 'active_on', 'value' => 1, 'label' => $this->l('Yes')],
                            ['id' => 'active_off', 'value' => 0, 'label' => $this->l('No')],
                        ],
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save'),
                ],
            ],
        ];

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = $this->table;
        $helper->module = $this;
        $helper->default_form_language = (int) Configuration::get('PS_LANG_DEFAULT');
        $helper->allow_employee_form_lang = Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ? Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') : 0;
        $helper->identifier = $this->identifier;
        $helper->submit_action = 'submitNajSocialFloat';
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false) . '&configure=' . $this->name;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->tpl_vars = [
            'fields_value' => [
                'NAJSOCIALFLOAT_TOP' => (int) Configuration::get('NAJSOCIALFLOAT_TOP'),
                'NAJSOCIALFLOAT_HIDE_MOBILE' => (int) Configuration::get('NAJSOCIALFLOAT_HIDE_MOBILE'),
            ],
        ];

        return $helper->generateForm([JooimPortfolioAdmin::fields($fieldsForm, $helper->tpl_vars['fields_value'])]);
    }

    public function hookActionFrontControllerSetMedia()
    {
        $this->context->controller->registerStylesheet(
            'najsocialfloat-css',
            'modules/' . $this->name . '/views/css/najsocialfloat.css',
            ['media' => 'all', 'priority' => 150]
        );
    }

    public function hookDisplayBeforeBodyClosingTag($params)
    {
        return $this->renderSidebar();
    }

    /**
     * Fallback for older/custom themes that do not execute displayBeforeBodyClosingTag.
     */
    public function hookDisplayFooter($params)
    {
        return $this->renderSidebar().$this->display(__FILE__, 'views/templates/hook/footer_attribution.tpl');
    }

    protected function renderSidebar()
    {
        static $alreadyRendered = false;
        if ($alreadyRendered) {
            return '';
        }

        $links = $this->getSocialLinks();
        if (empty($links)) {
            return '';
        }

        $alreadyRendered = true;

        $this->context->smarty->assign([
            'najsocialfloat_links' => $links,
            'najsocialfloat_top' => max(5, min(90, (int) Configuration::get('NAJSOCIALFLOAT_TOP'))),
            'najsocialfloat_hide_mobile' => (int) Configuration::get('NAJSOCIALFLOAT_HIDE_MOBILE'),
        ]);

        return $this->fetch($this->templateFile);
    }

    protected function getSocialLinks()
    {
        $links = [];
        $idLang = (int) $this->context->language->id;
        $baseUri = $this->_path . 'views/img/';

        foreach ($this->networks as $configSuffix => $network) {
            $url = Configuration::get('BLOCKSOCIAL_' . $configSuffix, $idLang);
            if (!$url) {
                $url = Configuration::get('BLOCKSOCIAL_' . $configSuffix);
            }
            $url = trim((string) $url);
            if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(strtolower((string) parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true) || parse_url($url, PHP_URL_USER) !== null || parse_url($url, PHP_URL_PASS) !== null) {
                continue;
            }

            $links[] = [
                'key' => $network['key'],
                'label' => $network['label'],
                'url' => $url,
                'icon' => $baseUri . $network['key'] . '.svg',
            ];
        }

        return $links;
    }

    private function checkPortfolioUpdate()
    {
        $result = ['checked'=>gmdate('Y-m-d H:i:s'), 'version'=>'', 'state'=>'unavailable'];
        if (function_exists('curl_init')) {
            $curl = curl_init('https://api.github.com/repos/JOO-INTERNET-MEDIA-LTD/jooim_socialfloat/releases/latest');
            $body = '';
            curl_setopt_array($curl, [CURLOPT_CONNECTTIMEOUT=>5, CURLOPT_TIMEOUT=>10, CURLOPT_FOLLOWLOCATION=>false,
                CURLOPT_SSL_VERIFYPEER=>true, CURLOPT_SSL_VERIFYHOST=>2, CURLOPT_USERAGENT=>'JOOIM-Socialfloat/'.$this->version,
                CURLOPT_WRITEFUNCTION=>static function ($handle, $chunk) use (&$body) {
                    if (strlen($body)+strlen($chunk)>262144) { return 0; }
                    $body.=$chunk; return strlen($chunk);
                }]);
            curl_exec($curl); $status=(int)curl_getinfo($curl,CURLINFO_HTTP_CODE); curl_close($curl);
            $data=json_decode($body,true);
            if ($status===404) { $result['state']='none'; }
            elseif ($status===200 && is_array($data) && empty($data['draft']) && empty($data['prerelease'])
                && preg_match('/^v?(\d+\.\d+\.\d+)$/D', $data['tag_name'] ?? '', $match)) {
                $result['version']=$match[1]; $result['state']='available';
            }
        }
        Configuration::updateValue('JOOIM_SOCIALFLOAT_UPDATE',json_encode($result));
    }

    private function portfolioPanels()
    {
        $e=static function ($value) { return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8'); };
        $update=json_decode((string)Configuration::get('JOOIM_SOCIALFLOAT_UPDATE'),true) ?: [];
        $status=empty($update['version']) ? $this->l('No published release could be verified.') :
            (version_compare($update['version'],$this->version,'>') ? $this->l('A new module version is available.') : $this->l('The module is up to date.'));
        $action=$this->context->link->getAdminLink('AdminModules',true,[],['configure'=>$this->name]);
        return '<div class="panel jooim-support"><h3>'.$e($this->l('Joobox support for this module')).'</h3><p>'.$e($this->l('This free GitHub module is provided without individual technical support. Installation, configuration, production testing, updates and troubleshooting are available to customers of Joobox PrestaShop Cloud or another paid service expressly agreed with JOO INTERNET MEDIA LTD.')).'</p><a class="btn btn-primary" href="https://support.joobox.eu" target="_blank" rel="noopener noreferrer">'.$e($this->l('Get Joobox support')).'</a> <a class="btn btn-default" href="https://github.com/JOO-INTERNET-MEDIA-LTD/jooim_socialfloat" target="_blank" rel="noopener noreferrer">GitHub</a></div>'
            .'<div class="panel jooim-updates"><h3>'.$e($this->l('Update check')).'</h3><p>'.$e($this->l('Current module version')).': '.$e($this->version).'</p><p>'.$e($this->l('Latest version on GitHub')).': '.$e($update['version'] ?? '—').'</p><p>'.$e($this->l('Last checked')).': '.$e($update['checked'] ?? '—').' UTC</p><p>'.$e($status).'</p><p>'.$e($this->l('For PrestaShop installation, do not use GitHub automatic Source code ZIP. Use only the installation ZIP file from the release assets.')).'</p><form method="post" action="'.$e($action).'"><input type="hidden" name="token" value="'.$e(Tools::getAdminTokenLite('AdminModules')).'"><button class="btn btn-default" name="checkSocialfloatUpdate" value="1">'.$e($this->l('Check now')).'</button></form></div>';
    }
}
