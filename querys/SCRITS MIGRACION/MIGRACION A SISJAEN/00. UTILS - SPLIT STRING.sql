-- split string in rows

CREATE FUNCTION dbo.splitstring ( @stringToSplit VARCHAR(MAX), @splitBy VARCHAR(MAX))
RETURNS
 @returnList TABLE ([Name] [nvarchar] (500))
AS
BEGIN

 DECLARE @name NVARCHAR(255)
 DECLARE @pos INT

 WHILE CHARINDEX(@splitBy, @stringToSplit) > 0
 BEGIN
  SELECT @pos  = CHARINDEX(@splitBy, @stringToSplit)  
  SELECT @name = SUBSTRING(@stringToSplit, 1, @pos-1)
  
  IF @name != ''
     INSERT INTO @returnList 
     SELECT @name

  SELECT @stringToSplit = SUBSTRING(@stringToSplit, @pos+1, LEN(@stringToSplit)-@pos)
 END

 INSERT INTO @returnList
 SELECT @stringToSplit

 RETURN
END

GO