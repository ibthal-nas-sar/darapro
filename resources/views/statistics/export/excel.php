protected $data;

    public function __construct($data)
    {
        $this->data = collect($data);
    }

    public function collection()
    {
        return $this->data->map(function ($item) {
            return [
                $item['label'],
                $item['total']
            ];
        });
    }

    public function headings(): array
    {
        return ['التصنيف', 'العدد'];
    }
