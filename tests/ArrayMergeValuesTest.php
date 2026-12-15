<?php

namespace Spatie\Test;

use PHPUnit\Framework\TestCase;
use function spatie\array_merge_values;

class ArrayMergeValuesTest extends TestCase
{
    /**
     * @test
     */
    public function it_can_handle_an_empty_array()
    {
        $this->assertSame(array_merge_values([]), []);
    }

    /**
     * @test
     */
    public function it_can_merge_multiple_arrays()
    {
        $this->assertSame(array_merge_values([1, 2], [3, 4]), [1, 2, 3, 4]);

        $this->assertSame(array_merge_values([1, 2], [3, 4], [5, 6]), [1, 2, 3, 4, 5, 6]);
    }

    /**
     * @test
     */
    public function it_will_return_unique_values()
    {
        $this->assertSame(array_merge_values([1, 2, 3], [2, 3, 4]), [1, 2, 3, 4]);

        $this->assertSame(array_merge_values([1, 1, 1], [2, 2, 2]), [1, 2]);
    }

    /**
     * @test
     */
    public function it_keeps_values_of_arrays_with_the_same_string_keys()
    {
        $this->assertSame(array_merge_values(['a' => 1, 'b' => 2], ['a' => 3, 'b' => 4]), [1, 2, 3, 4]);

        $this->assertSame(array_merge_values(['a' => 1], ['a' => 1, 'b' => 2]), [1, 2]);
    }
}
