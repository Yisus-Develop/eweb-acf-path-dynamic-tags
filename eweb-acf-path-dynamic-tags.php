<?php
/**
 * Plugin Name: Elementor – ACF Path Dynamic Tags (Selector)
 * Description: Dynamic Tags con selector de campos ACF (incluye subcampos de Group) + índice para Repeater.
 * Version: 1.1.3
 */
if (!defined('ABSPATH')) exit;

require_once plugin_dir_path( __FILE__ ) . 'includes/class-eweb-github-updater.php';

add_action( 'init', function() {
    new EWEB_GitHub_Updater( array(
        'owner'       => 'Yisus-Develop',
        'repo'        => 'eweb-acf-path-dynamic-tags',
        'plugin_file' => plugin_basename( __FILE__ ),
        'version'     => '1.1.3',
    ) );
} );

/* ========= Helpers ========= */

// Post ID de previsualización en Elementor
if (!function_exists('mc_el_current_post_id')) {
  function mc_el_current_post_id() {
    if (function_exists('get_the_ID') && get_the_ID()) return get_the_ID();
    if (class_exists('Elementor\Plugin')) {
      $doc = Elementor\Plugin::$instance->documents->get_current();
      if ($doc && method_exists($doc,'get_main_id')) {
        $pid = $doc->get_main_id();
        if ($pid) return $pid;
      }
    }
    return 0;
  }
}

// Aplanar campos (incluye subcampos de Group/Repeater)
if (!function_exists('mc_acf_flatten_fields')) {
  function mc_acf_flatten_fields($fields, $prefix = '', &$out = []) {
    if (!is_array($fields)) return $out;
    foreach ($fields as $f) {
      if (!is_array($f) || empty($f['name'])) continue;
      $name  = $f['name'];
      $label = isset($f['label']) ? $f['label'] : $name;
      $path  = $prefix ? ($prefix.'.'.$name) : $name;
      $out[$path] = $label . '  [' . $path . ']';
      if (!empty($f['sub_fields']) && is_array($f['sub_fields'])) {
        mc_acf_flatten_fields($f['sub_fields'], $path, $out);
      }
    }
    return $out;
  }
}

// Lista de paths disponibles (SIN filtrar por post_type, para que salgan en plantillas)
if (!function_exists('mc_acf_paths_for_context')) {
  function mc_acf_paths_for_context() {
    if (!function_exists('acf_get_field_groups')) return [];
    $paths = [];
    $groups = acf_get_field_groups();
    if (!$groups) return $paths;
    foreach ($groups as $g) {
      $fields = acf_get_fields($g['key']);
      if (!$fields) continue;
      mc_acf_flatten_fields($fields, '', $paths);
    }
    asort($paths);
    return $paths;
  }
}

/* ========= Registrar grupo (compat filter + método directo) ========= */
add_filter('elementor/dynamic_tags/groups', function($groups){
  $groups['mc-acf-path'] = [ 'title' => 'ACF Path (MarsChallenge)' ];
  return $groups;
});
add_action('elementor/loaded', function(){
  if (isset(Elementor\Plugin::$instance->dynamic_tags)
      && method_exists(Elementor\Plugin::$instance->dynamic_tags, 'register_group')) {
    Elementor\Plugin::$instance->dynamic_tags->register_group(
      'mc-acf-path',
      [ 'title' => 'ACF Path (MarsChallenge)' ]
    );
  }
});

/* ========= Registro de Tags ========= */
add_action('elementor/dynamic_tags/register', function($dynamic_tags){
  if ( ! did_action('elementor/loaded') ) return;
  if ( ! function_exists('get_field') ) return; // Requiere ACF

  abstract class MC_ACF_Path_Base extends Elementor\Core\DynamicTags\Tag {
    public function get_group() { return 'mc-acf-path'; }
    public function get_categories(){ return [ Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ]; }

    protected function register_controls() {
      $options = mc_acf_paths_for_context();

      $this->add_control('path_select', [
        'label' => 'ACF Field',
        'type'  => Elementor\Controls_Manager::SELECT2,
        'options' => $options,
        'multiple' => false,
        'label_block' => true,
        'description' => 'Selecciona el campo (incluye subcampos de Group).',
      ]);

      $this->add_control('repeater_index', [
        'label' => 'Índice Repeater (opcional)',
        'type'  => Elementor\Controls_Manager::NUMBER,
        'min' => 0, 'step' => 1, 'default' => 0,
        'description' => 'Si el path está dentro de un Repeater, elige el item (0,1,2...).',
      ]);

      $this->add_control('from_options', [
        'label' => 'Desde Options Page',
        'type'  => Elementor\Controls_Manager::SWITCHER,
        'description' => 'Lee desde post_id=options.',
      ]);

      $this->add_control('post_id', [
        'label' => 'Post ID (override)',
        'type'  => Elementor\Controls_Manager::TEXT,
        'placeholder' => 'auto (post actual / preview)',
        'description' => 'En plantillas, puedes forzar el ID del landing aquí.',
      ]);

      $this->add_control('path_manual', [
        'label' => 'Path manual (fallback)',
        'type'  => Elementor\Controls_Manager::TEXT,
        'placeholder' => 'lp_estado_del_pais.lp_titulo_estado_pais',
      ]);
    }

    protected function resolve_value($expect = 'text'){
      $path = trim($this->get_settings('path_select') ?: '');
      if (!$path) $path = trim($this->get_settings('path_manual') ?: '');
      if (!$path) return '';

      $idx  = $this->get_settings('repeater_index');
      $idx  = (is_numeric($idx) ? intval($idx) : null);

      $from_options = $this->get_settings('from_options') === 'yes';
      $post_id = trim($this->get_settings('post_id') ?: '');
      if ($from_options) {
        $post_id = 'options';
      } else {
        if ($post_id === '') {
          $post_id = mc_el_current_post_id();
          if (!$post_id) $post_id = get_the_ID();
        }
      }

      // Primer segmento
      $segments = preg_split('/\./', $path);
      $first    = array_shift($segments);
      $value    = function_exists('get_field') ? get_field($first, $post_id) : null;

      if($value === null && $post_id !== 'options'){
        $value = get_post_meta($post_id, $first, true);
      }

      // Navegar subniveles
      foreach($segments as $seg){
        if ($value === null || $value === '') break;
        if (is_array($value)) {
          if ($idx !== null && isset($value[$idx]) && is_array($value[$idx]) && array_key_exists($seg, $value[$idx])) {
            $value = $value[$idx][$seg];
          } else {
            $value = array_key_exists($seg, $value) ? $value[$seg] : null;
          }
        } else {
          $value = null;
        }
      }

      // Normalizar según tipo
      if ($expect === 'url' || $expect === 'image_url') {
        if (is_array($value) && isset($value['url'])) return esc_url($value['url']);
        if (is_numeric($value)) {
          $img = wp_get_attachment_image_src(intval($value), 'full');
          return $img ? esc_url($img[0]) : '';
        }
        return is_string($value) ? esc_url($value) : '';
      }

      if (is_array($value)) {
        if (count($value) === 1) return esc_html((string) array_values($value)[0]);
        return esc_html(json_encode($value, JSON_UNESCAPED_UNICODE));
      }
      if (is_bool($value)) return $value ? '1' : '0';
      return is_string($value) || is_numeric($value) ? wp_kses_post((string)$value) : '';
    }
  }

  /* --- Tags concretas --- */

  class MC_ACF_Path_Text extends MC_ACF_Path_Base {
    public function get_name(){ return 'mc-acf-path-text'; }
    public function get_title(){ return 'ACF Path: Text'; }
    public function render(){ echo $this->resolve_value('text'); }
  }

  class MC_ACF_Path_URL extends MC_ACF_Path_Base {
    public function get_name(){ return 'mc-acf-path-url'; }
    public function get_title(){ return 'ACF Path: URL'; }
    public function get_categories(){
      return [
        Elementor\Modules\DynamicTags\Module::URL_CATEGORY,
        Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY
      ];
    }
    public function render(){ echo $this->resolve_value('url'); }
  }

  class MC_ACF_Path_Image_URL extends MC_ACF_Path_Base {
    public function get_name(){ return 'mc-acf-path-image-url'; }
    public function get_title(){ return 'ACF Path: Image URL'; }
    public function get_categories(){
      return [
        Elementor\Modules\DynamicTags\Module::IMAGE_CATEGORY,
        Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY,
        Elementor\Modules\DynamicTags\Module::URL_CATEGORY
      ];
    }
    public function render(){ echo $this->resolve_value('image_url'); }
  }

  // Registro (doble, por compatibilidad con versiones)
    $dynamic_tags->register(new MC_ACF_Path_Text());
    $dynamic_tags->register(new MC_ACF_Path_URL());
    $dynamic_tags->register(new MC_ACF_Path_Image_URL());

    $mgr = Elementor\Plugin::$instance->dynamic_tags;
    if (method_exists($mgr, 'register_tag')) {
      $mgr->register_tag('MC_ACF_Path_Text');
      $mgr->register_tag('MC_ACF_Path_URL');
      $mgr->register_tag('MC_ACF_Path_Image_URL');
    }
  });
