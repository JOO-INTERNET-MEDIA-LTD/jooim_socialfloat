<?php
set_error_handler(static function($severity,$message,$file,$line){throw new ErrorException($message,0,$severity,$file,$line);});
define('_PS_VERSION_','8.2.0');
class Module {
    protected $context; protected $_path; public $name,$tab,$version,$author,$need_instance,$bootstrap,$displayName,$description,$ps_versions_compliancy;
    protected $_errors=[]; public static $legacy=false; public $hooks=[];
    public function __construct(){$this->context=Context::getContext();$this->_path='/shop/modules/'.$this->name.'/';}
    public static function isEnabled($name){return $name==='najsocialfloat' && self::$legacy;}
    public function l($text,$specific=null){return $text;}
    public function install(){return true;}public function uninstall(){return true;}
    public function registerHook($name){$this->hooks[]=$name;return true;}
    public function getPermission($name){return true;}
    public function displayError($text){return 'ERROR:'.$text;}public function displayWarning($text){return 'WARNING:'.$text;}
    public function displayConfirmation($text){return 'OK:'.$text;}
    public function _clearCache($template){}public function fetch($template){return $template;}
    public function display($file,$template){return $template;}
}
class Context {private static $instance;public $shop,$employee,$language,$smarty,$link;public static function getContext(){return self::$instance ?? (self::$instance=new self());}}
class Configuration {public static $values=[];public static function get($key,$lang=null){return self::$values[$key] ?? false;}public static function updateValue($key,$value){self::$values[$key]=$value;return true;}}
class Tools {public static $input=[];public static function getValue($key,$default=false){return self::$input[$key] ?? $default;}public static function isSubmit($key){return isset(self::$input[$key]);}public static function getAdminTokenLite($name){return 'synthetic-csrf';}}
class Shop {const CONTEXT_SHOP=1;public static $scope=1;public static function getContext(){return self::$scope;}}
class HelperForm {public function __set($name,$value){} public function generateForm($form){return '<form method="post"></form>';}}
$c=Context::getContext();$c->shop=(object)['id'=>1,'id_shop_group'=>1];$c->language=(object)['id'=>1];
$c->employee=new class{public $edit=true;public function can($a,$b){return $this->edit;}public function hasAuthOnShop($id){return $id===1;}};
$c->smarty=new class{public $values;public function assign($v){$this->values=$v;}};
$c->link=new class{public function getAdminLink(...$args){return 'https://shop.test/admin?token=synthetic-csrf';}};
require __DIR__.'/../jooim_socialfloat.php';
class SocialProbe extends Jooim_Socialfloat{public function links(){return $this->getSocialLinks();}protected function renderForm(){return '<form method="post"></form>';}}
$checks=0;function check($ok,$name){global $checks;++$checks;if(!$ok){throw new RuntimeException($name);}}
$m=new SocialProbe();check($m->name==='jooim_socialfloat'&&$m->version==='1.00.01','Identity and version');
Configuration::$values=['NAJSOCIALFLOAT_TOP'=>43,'NAJSOCIALFLOAT_HIDE_MOBILE'=>0,'BLOCKSOCIAL_FACEBOOK'=>'https://facebook.com/example','BLOCKSOCIAL_RSS'=>'javascript:alert(1)','BLOCKSOCIAL_INSTAGRAM'=>'https://user:pass@example.test/'];
check($m->install(),'Install');check(Configuration::$values['NAJSOCIALFLOAT_TOP']===43&&Configuration::$values['NAJSOCIALFLOAT_HIDE_MOBILE']===0,'Legacy preferences retained');
check(count($m->links())===1 && $m->links()[0]['icon']==='/shop/modules/jooim_socialfloat/views/img/facebook.svg','Safe link filtering and renamed asset path');
$m->uninstall();check(Configuration::$values['NAJSOCIALFLOAT_TOP']===43&&isset(Configuration::$values['BLOCKSOCIAL_FACEBOOK']),'Uninstall retains preferences/URLs');
Module::$legacy=true;check(!$m->install(),'Simultaneous legacy installation denied');Module::$legacy=false;
$valid=['submitNajSocialFloat'=>1,'NAJSOCIALFLOAT_TOP'=>'55','NAJSOCIALFLOAT_HIDE_MOBILE'=>'1','token'=>'synthetic-csrf','jooim_portfolio_shop'=>'1'];Tools::$input=$valid;
$_SERVER['REQUEST_METHOD']='GET';check(strpos($m->getContent(),'ERROR:')===0&&Configuration::$values['NAJSOCIALFLOAT_TOP']===43,'GET cannot save');
$_SERVER['REQUEST_METHOD']='POST';Tools::$input['token']='invalid';check(strpos($m->getContent(),'ERROR:')===0,'CSRF denied');
Tools::$input=$valid;Tools::$input['jooim_portfolio_shop']='2';check(strpos($m->getContent(),'ERROR:')===0,'Stale shop denied');
Tools::$input=$valid;$c->employee->edit=false;check(strpos($m->getContent(),'ERROR:')===0,'Read-only employee denied');$c->employee->edit=true;
$render=$m->getContent();check(Configuration::$values['NAJSOCIALFLOAT_TOP']===55&&Configuration::$values['NAJSOCIALFLOAT_HIDE_MOBILE']===1,'Authorized save');
check(strpos($render,'name="jooim_portfolio_shop"')!==false,'Form shop binding');
foreach(['4','91','5oops','6.2'] as $value){Tools::$input=$valid;Tools::$input['NAJSOCIALFLOAT_TOP']=$value;$m->getContent();check(Configuration::$values['NAJSOCIALFLOAT_TOP']===55,'Invalid top rejected');}
Tools::$input=[];check(strpos($m->hookDisplayBeforeBodyClosingTag([]),'module:jooim_socialfloat/')===0,'Renamed template path');
check($m->hookDisplayFooter([])==='views/templates/hook/footer_attribution.tpl','Sidebar rendered once; footer credit remains');
Shop::$scope=2;Tools::$input=$valid;check(strpos($m->getContent(),'WARNING:')===0,'Group cannot write');
echo 'PASS '.$checks." Socialfloat migration/security checks\n";
