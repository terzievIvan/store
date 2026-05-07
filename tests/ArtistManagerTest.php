<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../ArtistManager.php';

class ArtistManagerTest extends TestCase {
    
    public function testEmptyArrayOnInitialization(): void {
        $manager = new ArtistManager();
        
        $this->assertIsArray($manager->getAll());
        $this->assertEmpty($manager->getAll());
    }
    
    public function testSuccessfulAdd(): void {
        $manager = new ArtistManager();
        $item = ['name' => 'Vincent van Gogh', 'style' => 'Post-Impressionism'];
        
        $manager->add($item);
        
        $all = $manager->getAll();
        $this->assertCount(1, $all);
        $this->assertEquals($item, $all[0]);
    }
    
    public function testSuccessfulDelete(): void {
        $manager = new ArtistManager();
        $manager->add(['name' => 'Vincent van Gogh', 'style' => 'Post-Impressionism']);
        $manager->add(['name' => 'Pablo Picasso', 'style' => 'Cubism']);
        
        $result = $manager->delete('Vincent van Gogh');
        
        $this->assertTrue($result);
        
        $all = $manager->getAll();
        $this->assertCount(1, $all);
        $this->assertEquals('Pablo Picasso', $all[0]['name']);
    }
    
    public function testDeleteNonExistent(): void {
        $manager = new ArtistManager();
        $manager->add(['name' => 'Pablo Picasso', 'style' => 'Cubism']);
        
        $result = $manager->delete('Vincent van Gogh');
        
        $this->assertFalse($result);
        $this->assertCount(1, $manager->getAll());
    }
    
    public function testAddThrowsExceptionOnBadData(): void {
        $manager = new ArtistManager();
        
        $this->expectException(InvalidArgumentException::class);
        
        $manager->add(['name' => '', 'style' => '']);
    }
}
