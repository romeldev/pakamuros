<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class CreateSplitStringFunction extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        DB::connection('sigh')->statement("CREATE FUNCTION [dbo].[SplitStringWithRow]
        (
            @List NVARCHAR(MAX),
            @Delim VARCHAR(255)
        )
        RETURNS TABLE
        AS
            RETURN ( SELECT [Value], [RowNumber] FROM
              (
                SELECT  [Value] = LTRIM(RTRIM(SUBSTRING(@List, [Number], CHARINDEX(@Delim, @List + @Delim, [Number]) - [Number]))),
                [RowNumber] = ROW_NUMBER() OVER(ORDER BY Number)
                FROM (SELECT Number = ROW_NUMBER() OVER (ORDER BY name) FROM sys.all_objects) AS x
                      WHERE Number <= LEN(@List)
                      AND SUBSTRING(@Delim + @List, [Number], LEN(@Delim)) = @Delim
              ) AS y
        );");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::connection('sigh')->statement("DROP FUNCTION [dbo].[SplitStringWithRow];");
    }
}
