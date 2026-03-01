<?php
namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Product;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('ca_ES');
        $users = [];

        $products_data = [
            [
                'title' => 'Bicicleta de muntanya',
                'desc' => 'Bicicleta de muntanya en molt bon estat, poc us. Ideal per a rutes de natura.',
                'price' => 265.00,
                'image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'iPhone 13 Pro',
                'desc' => 'iPhone 13 Pro 256GB color negre. Bateria al 90%. Inclou carregador original.',
                'price' => 750.00,
                'image' => 'https://images.unsplash.com/photo-1632661674596-df8be070a5c5?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Laptop Dell XPS 15',
                'desc' => 'Portatil Dell XPS 15 Intel i7, 16GB RAM, 512GB SSD. Excel·lent estat.',
                'price' => 899.00,
                'image' => 'https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Sofà de 3 places',
                'desc' => 'Sofa de 3 places color gris. Molt comode i en bon estat. Recollida a domicili.',
                'price' => 320.00,
                'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Camera Sony Alpha A7',
                'desc' => 'Camera mirrorless Sony Alpha A7 III. Inclou objectiu 28-70mm i maleta.',
                'price' => 1200.00,
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Rellotge Casio vintage',
                'desc' => 'Rellotge Casio vintage en perfecte estat. Bateria nova. Model classic.',
                'price' => 45.00,
                'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Sabates Nike Air Max',
                'desc' => 'Nike Air Max talla 42. Usades poques vegades. Color blanc i negre.',
                'price' => 89.00,
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Guitarra acustica Yamaha',
                'desc' => 'Guitarra acustica Yamaha F310. Ideal per a principiants. Inclou funda.',
                'price' => 120.00,
                'image' => 'https://images.unsplash.com/photo-1510915361894-db8b60106cb1?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Lot de llibres de programacio',
                'desc' => 'Lot de 5 llibres de programacio: PHP, JavaScript, Python, SQL i HTML/CSS.',
                'price' => 60.00,
                'image' => 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Televisio Samsung 55"',
                'desc' => 'TV Samsung 55 polzades 4K Smart TV. Amb comandament i base original.',
                'price' => 450.00,
                'image' => 'https://images.unsplash.com/photo-1593359677879-a4bb92f829e1?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Teclat mecanic Keychron',
                'desc' => 'Teclat mecanic Keychron K2 switches Brown. Retroiluminat RGB. Impecable.',
                'price' => 95.00,
                'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Bicicleta electrica urbana',
                'desc' => 'Bicicleta electrica per a ciutat. Autonomia 60km. Carregador inclus.',
                'price' => 680.00,
                'image' => 'https://images.unsplash.com/photo-1571068316344-75bc76f77890?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Samsung Galaxy S22',
                'desc' => 'Samsung Galaxy S22 128GB color blau. Pantalla perfecta. Sense ratllades.',
                'price' => 550.00,
                'image' => 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'MacBook Air M2',
                'desc' => 'MacBook Air M2 8GB RAM 256GB SSD. Color gris espacial. Garantia vigent.',
                'price' => 1100.00,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Cadira gaming ergonomica',
                'desc' => 'Cadira gaming amb suport lumbar i reposabracos ajustables. Color negre i vermell.',
                'price' => 220.00,
                'image' => 'https://images.unsplash.com/photo-1598550476439-6847785fcea6?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'GoPro Hero 11',
                'desc' => 'GoPro Hero 11 Black. Inclou 3 bateries, selfie stick i maleta de transport.',
                'price' => 380.00,
                'image' => 'https://images.unsplash.com/photo-1508614589041-895b88991e3e?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Apple Watch Series 8',
                'desc' => 'Apple Watch Series 8 GPS 45mm. Caixa alumini negre. Corretja sport loop.',
                'price' => 320.00,
                'image' => 'https://images.unsplash.com/photo-1434493789847-2f02dc6ca35d?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Adidas Ultraboost 22',
                'desc' => 'Adidas Ultraboost 22 talla 41. Color blanc. Nomes usades 2 vegades.',
                'price' => 75.00,
                'image' => 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Auriculars Sony WH-1000XM5',
                'desc' => 'Auriculars Sony WH-1000XM5 amb cancel·lacio de soroll. Bateria 30h.',
                'price' => 280.00,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop'
            ],
            [
                'title' => 'Baix electric Fender Jazz',
                'desc' => 'Baix electric Fender Jazz Bass sunburst. Inclou amplificador petit i funda.',
                'price' => 450.00,
                'image' => 'https://images.unsplash.com/photo-1558098329-a11cff621064?w=400&h=300&fit=crop'
            ],
        ];

        for ($i = 0; $i < 5; $i++) {
            $user = new User();
            $user->setName($faker->name());
            $user->setEmail($faker->unique()->email());
            $user->setPassword($this->hasher->hashPassword($user, 'password123'));
            $manager->persist($user);
            $users[] = $user;
        }

        foreach ($products_data as $index => $data) {
            $product = new Product();
            $product->setTitle($data['title']);
            $product->setDescription($data['desc']);
            $product->setPrice($data['price']);
            $product->setImage($data['image']);
            $product->setCreatedAt(new \DateTime());
            $product->setOwner($users[array_rand($users)]);
            $manager->persist($product);
        }

        $manager->flush();
    }
}