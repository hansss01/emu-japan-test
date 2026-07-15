public function all()
{
    return $this->allQuery(

        "SELECT * FROM materials"

    );
}