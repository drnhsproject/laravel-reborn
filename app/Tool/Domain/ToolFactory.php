<?

use App\Tool\Domain\Tool;
use App\Tool\DTO\ToolDTO;

class ToolFactory
{
    public function buy(ToolDTO $toolDTO)
    {
        return new Tool(
            '0',
            $toolDTO->getName(),
            $toolDTO->getDescription()
        );
    }
}
