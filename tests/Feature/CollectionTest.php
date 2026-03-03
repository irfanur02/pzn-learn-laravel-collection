<?php

namespace Tests\Feature;

use App\Data\Person;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Collection;
use Illuminate\Support\LazyCollection;
use Tests\TestCase;

class CollectionTest extends TestCase
{
    public function testCreateCollection()
    {
        $collection = collect([1,2,3]);
        $this->assertEqualsCanonicalizing([1,2,3], $collection->all());
    }

    public function testForEach()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        foreach ($collection as $key => $value) {
            $this->assertEquals($key + 1, $value);
        }
    }

    public function testCrud()
    {
        $collection = collect([]);
        $collection->push(1,2,3);
        $this->assertEqualsCanonicalizing([1,2,3], $collection->all());

        $result = $collection->pop();
        $this->assertEquals(3, $result);
        $this->assertEqualsCanonicalizing([1,2], $collection->all());
    }

    public function testMap()
    {
        $collection = collect([1,2,3]);
        $result = $collection->map(function ($item) {
            return $item * 2;
        });
        $this->assertEqualsCanonicalizing([2,4,6], $result->all());
    }

    public function mapInto()
    {
        $collection = collect(['Eko']);
        $result = $collection->mapInto(Person::class);
        $this->assertEquals([new Person('Eko')], $result->all());
    }

    public function mapSpread()
    {
        $collection = collect([
            ["muhamaad", "irfan"],
            ["nur", "rochman"],
        ]);
        $result = $collection->mapSpread(function ($firstName, $lastName) {
            $fullName = $firstName . ' ' . $lastName;
            return new Person($fullName);
        });
        $this->assertEquals([
            new Person("muhammad irfan"),
            new Person("nur rochman"),
        ]);
    }

    public function mapToGroups()
    {
        $collection = collect([
            [
                'name' => 'irfanur',
                'departement' => 'IT'
            ],
            [
                'name' => 'rochman',
                'departement' => 'IT'
            ],
            [
                'name' => 'budi',
                'departement' => 'HR'
            ]
        ]);

        $result = $collection->mapToGroups(function ($person) {
            return [
                $person['departement'] => $person['name']
            ];
        });

        $this->assertEquals([
            'IT' => collect(['irfanur', 'rochman']),
            'HR' => collect(['budi']),
        ], $result->all());
    }

    public function testZip()
    {
        $collection1 = collect([1,2,3]);
        $collection2 = collect([4,5,6]);
        $collection3 = $collection1->zip($collection2);

        $this->assertEquals([
            collect([1,4]),
            collect([2,5]),
            collect([3,6]),
        ], $collection3->all());
    }

    public function testConcat()
    {
        $collection1 = collect([1,2,3]);
        $collection2 = collect([4,5,6]);
        $collection3 = $collection1->concat($collection2);

        $this->assertEquals([1,2,3,4,5,6], $collection3->all());
    }

    public function testCombine()
    {
        $collection1 = collect(["name", "country"]);
        $collection2 = collect(["irfanur", "indonesia"]);
        $collection3 = $collection1->combine($collection2);

        $this->assertEqualsCanonicalizing([
            "name" => "irfanur",
            "country" => "indonesia"
        ], $collection3->all());
    }

    public function testCollapse()
    {
        $collection = collect([
            [1,2,3],
            [4,5,6],
            [7,8,9],
        ]);
        $result = $collection->collapse();
        $this->assertEqualsCanonicalizing([1,2,3,4,5,6,7,8,9], $result->all());
    }

    public function testFlatMap()
    {
        $collection = collect([
            [
                "name" => "irfanur",
                "hobbies" => ["Coding", "Gaming"]
            ],
            [
                "name" => "rochman",
                "hobbies" => ["Reading", "Writing"]
            ]
        ]);
        $result = $collection->flatMap(function ($item) {
            $hobbies = $item["hobbies"];
            return $hobbies;
        });
        $this->assertEqualsCanonicalizing(["Coding", "Gaming", "Reading", "Writing"], $result->all());
    }

    public function testStringRepresentation()
    {
        $collection = collect(["muhammad", "irfanur", "rochman"]);

        $this->assertEquals("muhammad-irfanur-rochman", $collection->join("-"));
        $this->assertEquals("muhammad-irfanur_rochman", $collection->join("-", "_"));
    }

    public function testFilter()
    {
        $collection = collect([
            "irfan" => 100,
            "budi" => 80,
            "joko" => 90,
        ]);
        $result = $collection->filter(function ($value, $key) {
            return $value >= 90;
        });
        $this->assertEquals([
            "irfan" => 100,
            "joko" => 90,
        ], $result->all());
    }

    public function testFilterIndex()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9,10]);
        $result = $collection->filter(function ($value, $key) {
            return $value % 2 == 0;
        });

        $this->assertEqualsCanonicalizing([2,4,6,8,10], $result->all());
    }

    public function testPartition()
    {
        $collection = collect([
            "irfan" => 100,
            "budi" => 80,
            "joko" => 90,
        ]);
        [$result1, $result2] = $collection->partition(function ($value, $key) {
            return $value >= 90;
        });
        $this->assertEqualsCanonicalizing([
            "irfan" => 100,
            "joko" => 90,
        ], $result1->all());
        $this->assertEqualsCanonicalizing([
            "budi" => 80,
        ], $result2->all());
    }

    public function testTesting()
    {
        $collection = collect(["irfanur", "rochmna"]);
        $this->assertTrue($collection->contains("irfanur"));
        $this->assertTrue($collection->contains(function ($value, $key) {
            return $value == "irfanur";
        }));
    }

    public function testGrouping()
    {
        $collection = collect([
            [
                'name' => 'irfanur',
                'departement' => 'IT'
            ],
            [
                'name' => 'rochman',
                'departement' => 'IT'
            ],
            [
                'name' => 'budi',
                'departement' => 'HR'
            ]
        ]);

        $result = $collection->groupBy("departement");
        $this->assertEquals([
            "IT" => collect([
                [
                    'name' => 'irfanur',
                    'departement' => 'IT'
                ],
                [
                    'name' => 'rochman',
                    'departement' => 'IT'
                ]
            ]),
            "HR" => collect([
                [
                    'name' => 'budi',
                    'departement' => 'HR'
                ]
            ])
        ], $result->all());

        $result = $collection->groupBy(function ($value, $key) {
            return strtolower($value["departement"]);
        });

        $this->assertEquals([
            "it" => collect([
                [
                    'name' => 'irfanur',
                    'departement' => 'IT'
                ],
                [
                    'name' => 'rochman',
                    'departement' => 'IT'
                ]
            ]),
            "hr" => collect([
                [
                    'name' => 'budi',
                    'departement' => 'HR'
                ]
            ])
        ], $result->all());
    }

    public function testSlice()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $result = $collection->slice(3);
        $this->assertEqualsCanonicalizing([4,5,6,7,8,9], $result->all());

        $result = $collection->slice(3,2);
        $this->assertEqualsCanonicalizing([4,5], $result->all());
    }

    public function testTake()
    {
        $collection = collect([1,2,3,1,2,3,1,2,3]);
        $result = $collection->take(3);
        $this->assertEqualsCanonicalizing([1,2,3], $result->all());

        $result = $collection->takeUntil(function ($value, $key) {
            return $value == 3;
        });
        $this->assertEqualsCanonicalizing([1,2], $result->all());

        $result = $collection->takeWhile(function ($value, $key) {
            return $value < 3;
        });
        $this->assertEqualsCanonicalizing([1,2], $result->all());

        $result = $collection->filter(function ($value, $key) {
            return $value < 3;
        });
        $this->assertEqualsCanonicalizing([1,2,1,2,1,2], $result->all());

        // beda filter dan take
        // filter = [1,2,3,1,2,3,1,2,3]
        // filter(3)
        // result [1,2,1,2,1,2]
        // take(3)
        // result [1,2,1]
    }

    public function testSkip()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $result = $collection->skip(3);
        $this->assertEqualsCanonicalizing([4,5,6,7,8,9], $result->all());

        $result = $collection->skipUntil(function ($value, $key) {
            return $value == 3;
        });
        $this->assertEqualsCanonicalizing([3,4,5,6,7,8,9], $result->all());

        $result = $collection->skipWhile(function ($value, $key) {
            return $value < 3;
        });
        $this->assertEqualsCanonicalizing([3,4,5,6,7,8,9], $result->all());
    }

    public function testChunk()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9,10]);
        $result = $collection->chunk(3);
        $this->assertEqualsCanonicalizing([1,2,3], $result->all()[0]->all());
        $this->assertEqualsCanonicalizing([4,5,6], $result->all()[1]->all());
        $this->assertEqualsCanonicalizing([7,8,9], $result->all()[2]->all());
        $this->assertEqualsCanonicalizing([10], $result->all()[3]->all());
    }

    public function testFirst()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $result = $collection->first();
        $this->assertEquals(1, $result);

        $result = $collection->first(function ($value, $key) {
            return $value > 5;
        });
        $this->assertEquals(6, $result);
    }

    public function testLast()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $result = $collection->last();
        $this->assertEquals(9, $result);

        $result = $collection->last(function ($value, $key) {
            return $value < 5;
        });
        $this->assertEquals(4, $result);
    }

    public function testRandom()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $result = $collection->random();
        $this->assertTrue(in_array($result, [1,2,3,4,5,6,7,8,9]));
    }

    public function testCheckingExistence()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $this->assertTrue($collection->isNotEmpty());
        $this->assertFalse($collection->isEmpty());
        $this->assertTrue($collection->contains(3));
        $this->assertFalse($collection->contains(10));
        $this->assertTrue($collection->contains(function ($value, $key) {
            return $value == 8;
        }));
    }

    public function testOrdering()
    {
        $collection = collect([5,6,4,7,3,8,2,9,1]);
        $result = $collection->sort();
        $this->assertEqualsCanonicalizing([1,2,3,4,5,6,7,8,9], $result->all());
        $result = $collection->sortDesc();
        $this->assertEqualsCanonicalizing([9,8,7,6,5,4,3,2,1], $result->all());
    }

    public function testAggregate()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $result = $collection->sum();
        $this->assertEqualsCanonicalizing(45, $result);

        $result = $collection->avg();
        $this->assertEqualsCanonicalizing(5, $result);

        $result = $collection->max();
        $this->assertEqualsCanonicalizing(9, $result);

        $result = $collection->min();
        $this->assertEqualsCanonicalizing(1, $result);
    }

    public function testReduce()
    {
        $collection = collect([1,2,3,4,5,6,7,8,9]);
        $result = $collection->reduce(function ($carry, $item) {
            // iterasi 1 reduce(1,2) = 3
            // iterasi 2 reduce(3,3) = 6
            // iterasi 3 reduce(6,4) = 10
            return $carry + $item;
        });
        $this->assertEqualsCanonicalizing(45, $result);
    }

    public function testLazyCollection()
    {
        $collection = LazyCollection::make(function () {
            $value = 0;
            while (true) {
                yield $value;
                $value++;
            }
        });
        $result = $collection->take(10);

        $this->assertEqualsCanonicalizing([0,1,2,3,4,5,6,7,8,9], $result->all());
    }
}
