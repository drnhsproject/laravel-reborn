<?

namespace bc\Tool\Domain;

use bc\Tool\Domain\Tool;
use bc\Tool\DTO\ToolDTO;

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
