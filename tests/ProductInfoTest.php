<?php
use MomentumLab\Core\Product_Info;
use PHPUnit\Framework\TestCase;

final class ProductInfoTest extends TestCase {

	public function test_known_plugin_uses_the_translatable_text_even_if_the_server_has_one(): void {
		$info = Product_Info::of(
			array(
				'slug'        => 'mlab-faq',
				'name'        => 'mlab-faq',
				'description' => 'Text vom Server',
			)
		);
		$this->assertSame( 'MomentumLab FAQ', $info['name'] );
		$this->assertSame( 'FAQ', $info['short'] );
		$this->assertStringStartsWith( 'Manage frequently asked questions', $info['description'] );
		$this->assertSame( 'editor-help', $info['icon'] );
	}

	public function test_unknown_plugin_uses_the_server_texts(): void {
		$info = Product_Info::of(
			array(
				'slug'        => 'demo-plugin',
				'name'        => 'Demo Plugin',
				'description' => ' Ein Demo. ',
			)
		);
		$this->assertSame( 'Demo Plugin', $info['name'] );
		$this->assertSame( 'Demo Plugin', $info['short'] );
		$this->assertSame( 'Ein Demo.', $info['description'] );
	}

	public function test_unknown_plugin_with_a_bare_slug_gets_a_readable_name(): void {
		$info = Product_Info::of(
			array(
				'slug' => 'mlab-new-tool',
				'name' => 'mlab-new-tool',
			)
		);
		$this->assertSame( 'MomentumLab New Tool', $info['name'] );
		$this->assertSame( 'New Tool', $info['short'] );
		$this->assertSame( '', $info['description'] );
	}
}
